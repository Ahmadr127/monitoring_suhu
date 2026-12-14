<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SequenceSyncSeeder extends Seeder
{
    /**
     * Run the database seeds.
     * This seeder synchronizes PostgreSQL auto-increment sequences (primary keys)
     * with the actual maximum ID in each table.
     */
    public function run(): void
    {
        if (config('database.default') !== 'pgsql') {
            $this->command->info('SequenceSyncSeeder is only required for PostgreSQL. Skipping...');
            return;
        }

        $tables = [
            'tbl_unit',
            'tbl_roles',
            'tbl_menus',
            'tbl_users',
            'tbl_parameters_suhu',
            'tbl_jenis_suhu',
            'tbl_lokasi_titik_suhu',
            'tbl_setting_unit_suhu',
            'tbl_log_monitoring',
        ];

        foreach ($tables as $table) {
            try {
                // Get the sequence name for the 'id' column
                $sequence = DB::selectOne("SELECT pg_get_serial_sequence('{$table}', 'id') as seq");
                
                if ($sequence && $sequence->seq) {
                    $seqName = $sequence->seq;
                    
                    // Set the sequence val to the max id + 1
                    DB::statement("SELECT setval('{$seqName}', (SELECT COALESCE(MAX(id), 0) FROM {$table}) + 1, false)");
                }
            } catch (\Exception $e) {
                $this->command->warn("Could not sync sequence for table: {$table}. Error: " . $e->getMessage());
            }
        }

        $this->command->info('SequenceSyncSeeder: All PostgreSQL sequences synchronized successfully.');
    }
}
