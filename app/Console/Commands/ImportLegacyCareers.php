<?php

namespace App\Console\Commands;

use App\Models\CandidateReason;
use App\Models\CandidateStage;
use App\Models\Career;
use App\Services\Otp\OtpService;
use App\Services\Recruitment\DuplicateChecker;
use Illuminate\Console\Command;
use Illuminate\Http\File;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Imports the old CodeIgniter site's wm_careers rows (from an imported SQL dump)
 * and their CV files (from the extracted uploads/Resume folder) into career_applications.
 *
 * - Writes with the query builder, so no model events / observers / emails / SMS fire.
 * - Safe to re-run: rows already imported (legacy_id) are skipped.
 * - Positions with no matching opening get a new (inactive) opening in `careers`,
 *   so old applications are linked to a position. Use --no-openings to disable.
 */
class ImportLegacyCareers extends Command
{
    protected $signature = 'webmingo:import-careers
                            {--table=legacy_wm_careers : Table that holds the imported old wm_careers dump}
                            {--resumes= : Folder with the extracted old uploads/Resume files (default: storage/app/legacy/Resume)}
                            {--dry-run : Only report, write nothing}
                            {--relink : Re-try opening matching for already imported rows that have no opening}
                            {--no-openings : Do not create new (inactive) openings for unmatched positions}';

    protected $description = 'Import old-website career applications (SQL dump + resume files) into career_applications';

    /** old apply_for (lower-case) => clean position title */
    private const POSITIONS = [
        'web designer' => 'Web Designer',
        'php deveoper' => 'PHP Developer',
        'ios developer' => 'iOS Developer',
        'mern stack deveoper' => 'MERN Stack Developer',
        'business development' => 'Business Development Executive', // same as the existing opening
        'seo executive' => 'SEO Executive',
        'mean stack deveoper' => 'MEAN Stack Developer',
        'sales/marketing' => 'Sales/Marketing',
        'insidesales' => 'Inside Sales Executive',
    ];

    /** position title (lower-case) => department for auto-created openings */
    private const DEPARTMENTS = [
        'web designer' => 'Design',
        'php developer' => 'Development',
        'ios developer' => 'Development',
        'mern stack developer' => 'Development',
        'mean stack developer' => 'Development',
        'seo executive' => 'Marketing',
        'sales/marketing' => 'Business Development',
        'inside sales executive' => 'Business Development',
        'business development executive' => 'Business Development',
    ];

    /** old status => [stage title, reason title, reason remarks, candidate_interested, old label] */
    private const STATUS = [
        '0' => ['New Application', null, null, 'pending', 'Under Review'],
        '1' => ['Shortlisted', null, null, 'pending', 'Short-Listed'],
        '2' => ['Screening', null, null, 'pending', 'Follow-up'],
        '3' => ['Interview', null, null, 'pending', 'Interview Scheduled'],
        '4' => ['Selected', null, null, 'pending', 'Selected'],
        '5' => ['Closed', 'Candidate Not Interested', null, 'no', 'Not Interested'],
        '6' => ['Closed', 'Other', 'Rejected by us on the old website', 'pending', 'Rejected by us'],
        '7' => ['Closed', 'Fresher', null, 'pending', 'Fresher'],
    ];

    /** candidate_stages.bucket => career_applications.status */
    private const BUCKET_STATUS = [
        'new' => 'new',
        'shortlisted' => 'shortlisted',
        'interview' => 'shortlisted',
        'offered' => 'shortlisted',
        'joined' => 'hired',
        'closed' => 'rejected',
    ];

    private bool $dry = false;
    private bool $createOpenings = true;
    private array $stats = [
        'rows' => 0, 'imported' => 0, 'existing' => 0, 'relinked' => 0, 'duplicates' => 0,
        'no_opening' => 0, 'openings_created' => 0, 'cv_copied' => 0, 'cv_missing' => 0, 'cv_skipped' => 0, 'errors' => 0,
    ];
    private array $report = [];
    private array $unmatched = [];
    private array $createdOpenings = [];
    private array $seen = ['email' => [], 'phone' => [], 'hash' => []];
    private array $careerCache = [];
    private $stages;
    private $reasons;
    private $existing;

    public function handle(): int
    {
        $table = $this->option('table');
        $this->dry = (bool) $this->option('dry-run');
        $this->createOpenings = !$this->option('no-openings');
        $dir = rtrim($this->option('resumes') ?: storage_path('app/legacy/Resume'), '/\\');

        if (!Schema::hasTable($table)) {
            $this->error("Table `{$table}` not found. Import the SQL dump first.");

            return self::FAILURE;
        }

        if (!is_dir($dir)) {
            $this->error("Resume folder not found: {$dir}");

            return self::FAILURE;
        }

        $this->stages = CandidateStage::get(['id', 'title', 'bucket'])->keyBy('title');
        $this->reasons = CandidateReason::pluck('id', 'title');

        $missing = [];
        foreach (self::STATUS as [$stage, $reason]) {
            if (!$this->stages->has($stage)) {
                $missing[$stage] = "stage '{$stage}'";
            }
            if ($reason && !$this->reasons->has($reason)) {
                $missing[$reason] = "reason '{$reason}'";
            }
        }
        if ($missing) {
            $this->error('Missing in candidate_stages / candidate_reasons: ' . implode(', ', $missing));

            return self::FAILURE;
        }

        $this->existing = DB::table('career_applications')
            ->whereNotNull('legacy_id')
            ->get(['id', 'legacy_id', 'career_id'])
            ->keyBy('legacy_id');

        $rows = DB::table($table)->orderBy('created_at')->orderBy('id')->get();
        $this->stats['rows'] = $rows->count();

        $this->info(($this->dry ? '[DRY RUN] ' : '') . "Importing {$rows->count()} rows from `{$table}`, resumes from {$dir}");

        $bar = $this->output->createProgressBar($rows->count());
        $bar->start();

        foreach ($rows as $row) {
            $bar->advance();

            try {
                $this->importRow($row, $dir);
            } catch (\Throwable $e) {
                $this->stats['errors']++;
                $this->report[] = [$row->id, 'error', $e->getMessage()];
            }
        }

        $bar->finish();
        $this->newLine(2);

        $this->summary();

        return self::SUCCESS;
    }

    private function importRow(object $row, string $dir): void
    {
        $legacyId = (int) $row->id;
        $position = $this->position($row->apply_for);
        $careerId = $this->careerId($position);

        // Already imported earlier
        if ($this->existing->has($legacyId)) {
            $this->stats['existing']++;
            $ex = $this->existing[$legacyId];

            if ($this->option('relink') && !$ex->career_id && $careerId && !$this->dry) {
                DB::table('career_applications')->where('id', $ex->id)->update(['career_id' => $careerId]);
                $this->stats['relinked']++;
            }

            return;
        }

        // In a dry run new openings are not created, so only count real "no opening" cases
        if (!$careerId && !($this->dry && $this->createOpenings && $position !== 'Not specified')) {
            $this->stats['no_opening']++;
            $this->unmatched[$position] = ($this->unmatched[$position] ?? 0) + 1;
        }

        $email = strtolower(trim((string) $row->email));
        $phone = OtpService::normaliseMobile($row->number) ?? preg_replace('/\D/', '', (string) $row->number);

        [$resumePath, $hash] = $this->handleResume($row, $dir, $legacyId);

        $dupId = $this->findDuplicate($email, $phone, $hash);

        if ($dupId !== null) {
            $this->stats['duplicates']++;
        }

        [$stageTitle, $reasonTitle, $reasonRemarks, $interested, $oldLabel] = self::STATUS[(string) $row->status] ?? self::STATUS['0'];
        $stage = $this->stages[$stageTitle];

        $notes = ["Imported from old website (record #{$legacyId}). Old status: {$oldLabel}."];
        $extra = [];
        if (filled($row->current_ctc)) {
            $extra[] = 'Current CTC: ' . trim($row->current_ctc);
        }
        if (filled($row->total_experience)) {
            $extra[] = 'Experience: ' . trim($row->total_experience);
        }
        if ($extra) {
            $notes[] = 'Old form: ' . implode('; ', $extra);
        }

        $newId = 0;

        if (!$this->dry) {
            $newId = DB::table('career_applications')->insertGetId([
                'legacy_id' => $legacyId,
                'career_id' => $careerId,
                'position' => $position,
                'apply_type' => 'Job',
                'name' => trim((string) $row->name),
                'email' => $email,
                'phone' => $phone,
                'experience' => filled($row->total_experience) ? trim($row->total_experience) : null,
                'total_experience' => $this->years($row->total_experience),
                'notice_period' => filled($row->notice_period) ? trim($row->notice_period) : null,
                'resume_path' => $resumePath,
                'resume_hash' => $hash,
                'status' => self::BUCKET_STATUS[$stage->bucket] ?? 'new',
                'stage_id' => $stage->id,
                'reason_id' => $reasonTitle ? $this->reasons[$reasonTitle] : null,
                'reason_remarks' => $reasonRemarks,
                'source' => 'old_website',
                'recruiter_remarks' => implode("\n", $notes),
                'candidate_interested' => $interested,
                'duplicate_of_id' => $dupId,
                'mobile_verified' => 0,
                'admin_notified_at' => $row->created_at, // mark as already handled: no notification must ever fire
                'stage_changed_at' => $row->created_at,
                'created_at' => $row->created_at,
                'updated_at' => $row->created_at,
            ]);
        }

        $this->stats['imported']++;

        // Only "original" profiles are matched later (same rule as DuplicateChecker)
        if ($dupId === null) {
            foreach (['email' => $email, 'phone' => $phone, 'hash' => $hash] as $key => $value) {
                if ($value && !isset($this->seen[$key][$value])) {
                    $this->seen[$key][$value] = $newId;
                }
            }
        }
    }

    private function findDuplicate(string $email, ?string $phone, ?string $hash): ?int
    {
        foreach (['email' => $email, 'phone' => $phone, 'hash' => $hash] as $key => $value) {
            if ($value && isset($this->seen[$key][$value])) {
                return $this->seen[$key][$value];
            }
        }

        return DuplicateChecker::find($email, $phone, $hash)?->id;
    }

    /** @return array{0: ?string, 1: ?string} [stored path, sha256] */
    private function handleResume(object $row, string $dir, int $legacyId): array
    {
        $name = basename(trim((string) $row->resume));
        $src = $dir . DIRECTORY_SEPARATOR . $name;

        if ($name === '' || !is_file($src)) {
            $this->stats['cv_missing']++;
            $this->report[] = [$legacyId, 'cv missing', $name];

            return [null, null];
        }

        $ext = $this->detectExtension($src, $name);

        if (!$ext) {
            $this->stats['cv_skipped']++;
            $this->report[] = [$legacyId, 'cv skipped (file type not allowed)', $name];

            return [null, null];
        }

        $hash = hash_file('sha256', $src);

        if ($this->dry) {
            return ['dry-run', $hash];
        }

        $stored = Storage::putFileAs('career-resumes', new File($src), "legacy_{$legacyId}_" . Str::random(8) . ".{$ext}");
        $this->stats['cv_copied']++;

        return [$stored ?: null, $hash];
    }

    /**
     * Decide the real file type from the content (old uploads had no checks and some
     * file names have a wrong or missing extension). Returns null when not allowed.
     */
    private function detectExtension(string $path, string $name): ?string
    {
        $mime = (new \finfo(FILEINFO_MIME_TYPE))->file($path) ?: '';
        $orig = strtolower(pathinfo($name, PATHINFO_EXTENSION));

        $byMime = match (true) {
            $mime === 'application/pdf' => 'pdf',
            $mime === 'application/msword' => 'doc',
            $mime === 'application/vnd.openxmlformats-officedocument.wordprocessingml.document' => 'docx',
            $mime === 'image/jpeg' => 'jpg',
            $mime === 'image/png' => 'png',
            default => null,
        };

        if ($byMime) {
            return $byMime;
        }

        if (in_array($mime, ['application/vnd.ms-office', 'application/x-ole-storage', 'application/CDFV2'], true)) {
            return 'doc';
        }

        if ($mime === 'application/zip') {
            $zip = new \ZipArchive();

            if ($zip->open($path) === true) {
                $isDocx = $zip->locateName('word/document.xml') !== false;
                $zip->close();

                if ($isDocx) {
                    return 'docx';
                }
            }

            return $orig === 'pages' ? 'pages' : null;
        }

        return null;
    }

    private function position(?string $raw): string
    {
        $raw = trim((string) preg_replace('/\s+/', ' ', (string) $raw));

        return self::POSITIONS[mb_strtolower($raw)] ?? ($raw !== '' ? $raw : 'Not specified');
    }

    /**
     * Opening whose title matches the position (case-insensitive).
     * If none exists, creates a new inactive opening (unless --no-openings / dry-run).
     */
    private function careerId(string $position): ?int
    {
        $key = mb_strtolower($position);

        if (array_key_exists($key, $this->careerCache)) {
            return $this->careerCache[$key];
        }

        $id = Career::whereRaw('LOWER(title) = ?', [$key])->value('id');

        if (!$id && $this->createOpenings && $position !== 'Not specified') {
            $id = $this->createOpening($position);
        }

        return $this->careerCache[$key] = $id ? (int) $id : null;
    }

    /**
     * Creates a closed/inactive opening so old applicants have a position to belong to.
     * status = 0, so it is NOT shown on the public careers page. Activate/edit it in admin if needed.
     */
    private function createOpening(string $position): ?int
    {
        $this->createdOpenings[$position] = true;

        if ($this->dry) {
            return null;
        }

        $slug = Str::slug($position);

        // slug already used (e.g. title differs only by punctuation) => reuse that opening
        $existingId = DB::table('careers')->where('slug', $slug)->value('id');
        if ($existingId) {
            return (int) $existingId;
        }

        $now = now();

        $id = DB::table('careers')->insertGetId([
            'title' => $position,
            'slug' => $slug,
            'department' => self::DEPARTMENTS[mb_strtolower($position)] ?? 'Other',
            'type' => 'Job',
            'employment_type' => 'Full-time',
            'work_mode' => 'Onsite',
            'location' => 'Noida',
            'experience' => null,
            'salary' => null,
            'short_description' => "Legacy opening for {$position} (created during old website import).",
            'description' => "<p>Legacy opening created while importing applications from the old website.</p>",
            'responsibilities' => '',
            'requirements' => '',
            'nice_to_have' => '',
            'meta_title' => $position . ' | Careers at Web Mingo',
            'meta_description' => "Legacy opening for {$position}.",
            'status' => 0,
            'sort_order' => ((int) DB::table('careers')->max('sort_order')) + 1,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        $this->stats['openings_created']++;

        return (int) $id;
    }

    private function years(?string $value): ?float
    {
        return preg_match('/^\s*(\d+(?:\.\d+)?)\s*(?:years?|yrs?)?\s*$/i', (string) $value, $m) ? (float) $m[1] : null;
    }

    private function summary(): void
    {
        $s = $this->stats;

        $this->table(['Item', 'Count'], [
            ['Rows in old table', $s['rows']],
            [$this->dry ? 'Would import' : 'Imported', $s['imported']],
            ['Already imported earlier (skipped)', $s['existing']],
            ['Opening re-linked (--relink)', $s['relinked']],
            ['Flagged as duplicate', $s['duplicates']],
            [$this->dry ? 'New openings that would be created' : 'New openings created', $this->dry ? count($this->createdOpenings) : $s['openings_created']],
            ['No matching opening (career_id empty)', $s['no_opening']],
            ['CV copied', $s['cv_copied']],
            ['CV file missing in folder', $s['cv_missing']],
            ['CV skipped (type not allowed)', $s['cv_skipped']],
            ['Errors', $s['errors']],
        ]);

        if ($this->createdOpenings) {
            $this->info(($this->dry ? 'Openings that would be created' : 'Openings created') . ' (inactive, hidden from careers page):');
            foreach (array_keys($this->createdOpenings) as $position) {
                $this->line("  - {$position}");
            }
        }

        if ($this->unmatched) {
            $this->warn('Positions with no matching opening (career_id empty):');
            foreach ($this->unmatched as $position => $count) {
                $this->line("  {$count}  {$position}");
            }
        }

        if ($this->report) {
            $file = storage_path('app/legacy/import-report-' . date('Ymd-His') . '.csv');
            @mkdir(dirname($file), 0775, true);
            $fh = fopen($file, 'w');
            fputcsv($fh, ['legacy_id', 'issue', 'detail']);
            foreach ($this->report as $line) {
                fputcsv($fh, $line);
            }
            fclose($fh);
            $this->warn('Problem rows saved to ' . $file);
        }

        $this->info($this->dry ? 'Dry run: nothing was written.' : 'Done.');
    }
}