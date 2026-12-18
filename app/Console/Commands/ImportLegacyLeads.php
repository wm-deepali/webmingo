<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Imports the old CodeIgniter CRM's e-commerce campaign leads (wm_service_web_enquiries dump)
 * and their follow-up notes (wm_service_web_enquiry_notes dump) into leads / lead_notes / lead_activities.
 *
 * - Writes with the query builder, so no model events / observers / emails / SMS fire.
 * - Safe to re-run: leads are matched by leads.legacy_id, notes by (lead, text, created_at).
 * - Old state / city ids are translated by NAME (old id -> legacy_states / legacy_cities -> new states / cities).
 */
class ImportLegacyLeads extends Command
{
    protected $signature = 'webmingo:import-leads
                            {--table=legacy_wm_service_web_enquiries : Table that holds the imported old leads dump}
                            {--notes-table=legacy_wm_service_web_enquiry_notes : Table that holds the imported old notes dump}
                            {--legacy-states=legacy_states : Old states table (state_id, state_name)}
                            {--legacy-cities=legacy_cities : Old cities table (city_id, city_name)}
                            {--dry-run : Only report, write nothing}
                            {--all : Import every row, not only e-commerce campaign leads}
                            {--include-partial : Also import rows where the form was never submitted (is_submitted = 0)}
                            {--no-location : Do not set state / city at all}
                            {--no-notes : Skip follow-up notes}';

    protected $description = 'Import old CRM e-commerce campaign leads (and their notes) into the new leads table';

    private const OLD_PREFIX = 'ECOMM';

    private const STATUSES = [
        'New Lead', 'Under Follow-up', 'Quotation Sent', 'Under Negotiation',
        'Successfully Closed', 'Not Converted', 'Invalid Lead',
    ];

    private const LEAD_TYPES = ['Hot', 'Warm', 'Cold', 'Invalid'];

    /** old / alternate spelling (normalised) => spelling used in the new states / cities data */
    private const ALIASES = [
        'gurgaon' => 'gurugram',
        'bulandshahar' => 'bulandshahr',
        'uttaranchal' => 'uttarakhand',
        'orissa' => 'odisha',
        'pondicherry' => 'puducherry',
        'nct of delhi' => 'delhi',
        'allahabad' => 'prayagraj',
    ];

    private bool $dry = false;
    private bool $useLocation = true;
    private array $stats = [
        'rows' => 0, 'imported' => 0, 'existing' => 0, 'partial_skipped' => 0,
        'notes_imported' => 0, 'notes_existing' => 0, 'notes_orphan' => 0, 'errors' => 0,
    ];
    private array $errors = [];
    private array $wouldImport = [];
    private array $unresolved = [];
    private array $legacyStates = [];
    private array $legacyCities = [];
    private array $newStates = [];
    private array $newCities = [];
    private $existing;

    public function handle(): int
    {
        $table = $this->option('table');
        $this->dry = (bool) $this->option('dry-run');
        $this->useLocation = !$this->option('no-location');

        if (!Schema::hasTable($table)) {
            $this->error("Table `{$table}` not found. Import the SQL dump first.");

            return self::FAILURE;
        }

        if (!Schema::hasColumn('leads', 'legacy_id')) {
            $this->error('leads.legacy_id column missing. Run: php artisan migrate');

            return self::FAILURE;
        }

        if ($this->useLocation && !$this->loadLocations()) {
            return self::FAILURE;
        }

        $this->existing = DB::table('leads')->whereNotNull('legacy_id')->pluck('id', 'legacy_id');

        $query = DB::table($table)->orderBy('created_at')->orderBy('id');

        if (!$this->option('all')) {
            $query->where(function ($q) {
                $q->where('service_id', 'like', 'E-Commerce%')
                    ->orWhere('package', 'like', '%24,999%')
                    ->orWhere('package', 'like', '%24999%');
            });
        }

        $rows = $query->get();
        $this->stats['rows'] = $rows->count();

        $this->info(($this->dry ? '[DRY RUN] ' : '') . "Importing {$rows->count()} leads from `{$table}`");

        foreach ($rows as $row) {
            try {
                $this->importRow($row);
            } catch (\Throwable $e) {
                $this->stats['errors']++;
                $this->errors[] = "#{$row->id}: " . $e->getMessage();
            }
        }

        if (!$this->option('no-notes')) {
            $this->importNotes();
        }

        $this->summary();

        return self::SUCCESS;
    }

    /** Loads old id => name and new name => id lookups. Returns false (with an error shown) if something is missing. */
    private function loadLocations(): bool
    {
        $ls = $this->option('legacy-states');
        $lc = $this->option('legacy-cities');

        foreach ([$ls, $lc] as $t) {
            if (!Schema::hasTable($t)) {
                $this->error("Table `{$t}` not found. Import the old states / cities tables first (see steps), or use --no-location.");

                return false;
            }
        }

        $this->legacyStates = DB::table($ls)->pluck('state_name', 'state_id')->all();
        $this->legacyCities = DB::table($lc)->pluck('city_name', 'city_id')->all();

        foreach (DB::table('states')->get(['id', 'name']) as $s) {
            $this->newStates[$this->norm($s->name)] = (int) $s->id;
        }

        if (!$this->newStates) {
            $this->error('New `states` table is empty. Run: php artisan webmingo:import-locations');

            return false;
        }

        foreach (DB::table('cities')->get(['id', 'state_id', 'name']) as $c) {
            $this->newCities[(int) $c->state_id][$this->norm($c->name)] = (int) $c->id;
        }

        return true;
    }

    private function importRow(object $row): void
    {
        $legacyId = (int) $row->id;

        if ($this->existing->has($legacyId)) {
            $this->stats['existing']++;

            return;
        }

        if (!$this->option('include-partial') && !(int) $row->is_submitted) {
            $this->stats['partial_skipped']++;

            return;
        }

        $this->stats['imported']++;
        $this->wouldImport[$legacyId] = true;

        [$stateId, $cityId] = $this->useLocation
            ? $this->resolveLocation($row->state, $row->city)
            : [null, null];

        if ($this->dry) {
            return;
        }

        $status = in_array($row->status, self::STATUSES, true) ? $row->status : 'New Lead';
        $leadType = in_array($row->lead_type, self::LEAD_TYPES, true) ? $row->lead_type : null;
        $source = $this->clean($row->lead_source) ?? 'Website';
        $createdAt = $row->created_at;

        $mobile = preg_replace('/\D/', '', (string) $row->mobile);
        if (strlen($mobile) > 10) {
            $mobile = substr($mobile, -10);
        }

        DB::transaction(function () use ($row, $legacyId, $status, $leadType, $source, $createdAt, $mobile, $stateId, $cityId) {
            $leadId = DB::table('leads')->insertGetId([
                'legacy_id' => $legacyId,
                'lead_source' => $source,
                'form_type' => $this->clean($row->form_type),
                'source_type' => null,
                'source_id' => null,
                'service_type' => $this->clean($row->service_type),
                'full_name' => $this->clean($row->full_name) ?? 'Unknown',
                'business_name' => $this->clean($row->business_name),
                'entity_type' => $this->clean($row->entity_type),
                'gst_number' => $this->clean($row->gst_number),
                'cin_number' => $this->clean($row->cin_number),
                'email' => $this->clean($row->email),
                'country_code' => (string) ($row->country_code ?: 91),
                'mobile' => $mobile,
                'mobile_verified' => 0,
                'website' => $this->clean($row->website),
                'industry' => $this->clean($row->industry),
                'address' => $this->clean($row->address),
                'state' => $stateId,
                'city' => $cityId,
                'pincode' => $this->clean($row->pincode),
                'details' => $this->clean($row->details),
                'status' => $status,
                'lead_type' => $leadType,
                'not_converted_reason' => $this->clean($row->not_converted_reason),
                'created_by' => null,
                'created_at' => $createdAt,
                'updated_at' => $createdAt,
            ]);

            $code = self::OLD_PREFIX . str_pad((string) $row->id, 5, '0', STR_PAD_LEFT);
            $parts = ["Lead created ({$source}). Imported from old CRM ({$code})."];
            if ($package = $this->clean($row->package)) {
                $parts[] = "Package: {$package}.";
            }
            if ($service = $this->clean($row->service_id)) {
                $parts[] = "Service: {$service}.";
            }
            $device = trim(($this->clean($row->device) ?? '') . ' ' . ($this->clean($row->browser) ?? ''));
            if ($device !== '') {
                $parts[] = 'Device: ' . str_replace(' ', ' / ', $device) . '.';
            }

            DB::table('lead_activities')->insert([
                'lead_id' => $leadId, 'user_id' => null, 'type' => 'created',
                'to_value' => 'New Lead', 'note' => implode(' ', $parts),
                'created_at' => $createdAt, 'updated_at' => $createdAt,
            ]);

            if ($status !== 'New Lead') {
                DB::table('lead_activities')->insert([
                    'lead_id' => $leadId, 'user_id' => null, 'type' => 'status',
                    'from_value' => 'New Lead', 'to_value' => $status,
                    'created_at' => $createdAt, 'updated_at' => $createdAt,
                ]);
            }

            $this->existing[$legacyId] = $leadId;
        });
    }

    private function importNotes(): void
    {
        $table = $this->option('notes-table');

        if (!Schema::hasTable($table)) {
            $this->warn("Notes table `{$table}` not found, notes skipped. Import that dump and run again.");

            return;
        }

        $notes = DB::table($table)->orderBy('created_at')->orderBy('id')->get();

        foreach ($notes as $n) {
            try {
                $legacyId = (int) $n->enquiry_id;
                $leadId = $this->existing[$legacyId] ?? null;

                if (!$leadId && !isset($this->wouldImport[$legacyId])) {
                    $this->stats['notes_orphan']++;

                    continue;
                }

                $text = trim((string) $n->note);
                if ($text === '') {
                    continue;
                }

                $createdAt = $n->created_at ?: now();
                $followup = $this->clean($n->next_followup_date);

                if ($this->dry || !$leadId) {
                    $this->stats['notes_imported']++;

                    continue;
                }

                $exists = DB::table('lead_notes')
                    ->where('lead_id', $leadId)->where('note', $text)->where('created_at', $createdAt)
                    ->exists();

                if ($exists) {
                    $this->stats['notes_existing']++;

                    continue;
                }

                DB::transaction(function () use ($leadId, $text, $followup, $createdAt) {
                    DB::table('lead_notes')->insert([
                        'lead_id' => $leadId, 'user_id' => null, 'note' => $text,
                        'next_followup_date' => $followup,
                        'created_at' => $createdAt, 'updated_at' => $createdAt,
                    ]);

                    DB::table('lead_activities')->insert([
                        'lead_id' => $leadId, 'user_id' => null, 'type' => 'note',
                        'to_value' => $followup, 'note' => $text,
                        'created_at' => $createdAt, 'updated_at' => $createdAt,
                    ]);
                });

                $this->stats['notes_imported']++;
            } catch (\Throwable $e) {
                $this->stats['errors']++;
                $this->errors[] = "note #{$n->id}: " . $e->getMessage();
            }
        }
    }

    /** Old state / city ids => [new state id, new city id], matched by name. Unmatched ones are reported. */
    private function resolveLocation($oldState, $oldCity): array
    {
        $stateId = null;
        $cityId = null;

        $os = trim((string) $oldState);
        $oc = trim((string) $oldCity);

        if ($os !== '' && ctype_digit($os)) {
            $name = $this->legacyStates[(int) $os] ?? null;
            $stateId = $name ? ($this->newStates[$this->norm($name)] ?? null) : null;

            if (!$stateId) {
                $this->unresolved['state ' . $os . ' (' . ($name ?? 'not in legacy_states') . ')'] =
                    ($this->unresolved['state ' . $os . ' (' . ($name ?? 'not in legacy_states') . ')'] ?? 0) + 1;
            }
        }

        if ($oc !== '' && ctype_digit($oc)) {
            $name = $this->legacyCities[(int) $oc] ?? null;
            $cityId = ($name && $stateId) ? ($this->newCities[$stateId][$this->norm($name)] ?? null) : null;

            if (!$cityId) {
                $label = 'city ' . $oc . ' (' . ($name ?? 'not in legacy_cities') . ')';
                $this->unresolved[$label] = ($this->unresolved[$label] ?? 0) + 1;
            }
        }

        return [$stateId, $cityId];
    }

    private function norm($value): string
    {
        $v = mb_strtolower(trim((string) preg_replace('/\s+/', ' ', str_replace('&', 'and', (string) $value))));

        return self::ALIASES[$v] ?? $v;
    }

    /** Trim, drop invisible direction marks, empty string => null. */
    private function clean($value): ?string
    {
        if ($value === null) {
            return null;
        }

        $value = preg_replace('/[\x{200B}-\x{200F}\x{202A}-\x{202E}\x{FEFF}]/u', '', (string) $value);
        $value = trim($value);

        return $value === '' ? null : $value;
    }

    private function summary(): void
    {
        $s = $this->stats;

        $this->newLine();
        $this->table(['Item', 'Count'], [
            ['Leads in old table (after e-commerce filter)', $s['rows']],
            [$this->dry ? 'Leads that would be imported' : 'Leads imported', $s['imported']],
            ['Already imported earlier (skipped)', $s['existing']],
            ['Partial / never submitted (skipped)', $s['partial_skipped']],
            [$this->dry ? 'Notes that would be imported' : 'Notes imported', $s['notes_imported']],
            ['Notes already imported (skipped)', $s['notes_existing']],
            ['Notes of leads not imported (skipped)', $s['notes_orphan']],
            ['Errors', $s['errors']],
        ]);

        if ($this->unresolved) {
            $this->warn('State / city that could not be matched by name (left empty on those leads):');
            foreach ($this->unresolved as $label => $count) {
                $this->line("  {$count}  {$label}");
            }
        }

        foreach ($this->errors as $e) {
            $this->warn($e);
        }

        $this->info($this->dry ? 'Dry run: nothing was written.' : 'Done.');
    }
}