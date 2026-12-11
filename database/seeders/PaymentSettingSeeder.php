<?php

namespace Database\Seeders;

use App\Models\PaymentSetting;
use Illuminate\Database\Seeder;

class PaymentSettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create default payment settings only if table is empty
        if (PaymentSetting::count() === 0) {
            PaymentSetting::create([
                'rate' => 30.00,           // Base rate per day
                'monthly_rate' => 500.00,  // Base rate per month
                'ssl' => 2.5,               // SSL percentage (2.5%)
                'vat' => 18.00,             // VAT percentage (18%)
            ]);

            $this->command->info('Payment settings seeded successfully!');
        } else {
            $this->command->info('Payment settings already exist, skipping seed.');
        }
    }
}
