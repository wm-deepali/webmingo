<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

/**
 * Loads India's states / union territories and cities from database/data/india_locations.json
 * (public data: dr5hn/countries-states-cities-database) into `states` and `cities`.
 *
 * - Matches by name (case-insensitive), so existing rows are never duplicated or changed.
 * - Safe to re-run.
 */
class ImportLocations extends Command
{
    protected $signature = 'webmingo:import-locations
                            {--file= : JSON file (default: database/data/india_locations.json)}
                            {--dry-run : Only report, write nothing}';

    protected $description = 'Import India states and cities from the bundled public-data JSON';

    public function handle(): int
    {
        $file = $this->option('file') ?: database_path('data/india_locations.json');
        $dry = (bool) $this->option('dry-run');

        if (!is_file($file)) {
            $this->error("File not found: {$file}");

            return self::FAILURE;
        }

        $data = json_decode(file_get_contents($file), true);

        if (!is_array($data) || !$data) {
            $this->error('Invalid JSON file.');

            return self::FAILURE;
        }

        $stateIds = [];
        foreach (DB::table('states')->get(['id', 'name']) as $s) {
            $stateIds[mb_strtolower(trim($s->name))] = $s->id;
        }

        $stats = ['states_new' => 0, 'states_existing' => 0, 'cities_new' => 0, 'cities_existing' => 0];

        DB::beginTransaction();

        try {
            foreach ($data as $state) {
                $key = mb_strtolower(trim($state['name']));

                if (isset($stateIds[$key])) {
                    $stats['states_existing']++;
                    $stateId = $stateIds[$key];
                } else {
                    $stats['states_new']++;
                    $stateId = $dry ? 0 : DB::table('states')->insertGetId(['name' => $state['name']]);
                    $stateIds[$key] = $stateId;
                }

                $have = [];
                if ($stateId) {
                    foreach (DB::table('cities')->where('state_id', $stateId)->pluck('name') as $name) {
                        $have[mb_strtolower(trim($name))] = true;
                    }
                }

                $rows = [];
                foreach ($state['cities'] as $city) {
                    $ck = mb_strtolower(trim($city));

                    if (isset($have[$ck])) {
                        $stats['cities_existing']++;

                        continue;
                    }

                    $have[$ck] = true;
                    $stats['cities_new']++;
                    $rows[] = ['state_id' => $stateId, 'name' => $city];
                }

                if (!$dry) {
                    foreach (array_chunk($rows, 500) as $chunk) {
                        DB::table('cities')->insert($chunk);
                    }
                }
            }

            $dry ? DB::rollBack() : DB::commit();
        } catch (\Throwable $e) {
            DB::rollBack();
            $this->error($e->getMessage());

            return self::FAILURE;
        }

        $this->table(['Item', 'Count'], [
            [$dry ? 'States that would be added' : 'States added', $stats['states_new']],
            ['States already present', $stats['states_existing']],
            [$dry ? 'Cities that would be added' : 'Cities added', $stats['cities_new']],
            ['Cities already present', $stats['cities_existing']],
        ]);

        $this->info($dry ? 'Dry run: nothing was written.' : 'Done.');

        return self::SUCCESS;
    }
}