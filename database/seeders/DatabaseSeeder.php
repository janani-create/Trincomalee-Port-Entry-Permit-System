<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed master data and optional local demo accounts.
     */
    public function run(): void
    {
        $this->call([
            UserSeeder::class,
            PaymentSettingSeeder::class,
            CompanySeeder::class,
            DesignationSeeder::class,
            VehicleSeeder::class,
            ReasonSeeder::class,
        ]);

        $this->command?->info('Database seeding completed successfully.');
    }
}
