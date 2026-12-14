<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class MonitoringSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Redundant unit and parameter creation commented out to avoid conflict with UnitSeeder & ParameterSeeder
        /*
        $units = [
            'Pemantauan Suhu Ruangan dan Kelembapan',
            ...
        ];
        */
        
        $this->command->info('MonitoringSeeder: Redundant creation skipped. Use ParameterSeeder for unit-parameter mapping.');
    }
}
