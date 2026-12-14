<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Role;
use App\Models\Unit;
use App\Models\Menu;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            MasterDataSeeder::class,
            TitikPantauSeeder::class, // Added here so MonitoringLogSeeder has data to work with
            UserSeeder::class,
            // KaryawanSeeder::class,
            // MonitoringLogSeeder::class,
        ]);

        // 4. Reset Sequences (Fix PostgreSQL Unique Violations)
        $this->call(SequenceSyncSeeder::class);
        
        $this->command->info('DatabaseSeeder: System initialization and sequence sync complete.');
    }
}
