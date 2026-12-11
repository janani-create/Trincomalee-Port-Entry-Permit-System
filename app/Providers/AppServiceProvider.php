<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Force HTTPS in production
        if (app()->environment('production')) {
            \Illuminate\Support\Facades\URL::forceScheme('https');
        }
        
        // Auto-seed reference data in production when tables are empty.
        if (app()->environment('production')) {
            try {
                // Auto-seed master data tables if empty
                if (\App\Models\Company::count() === 0 || \App\Models\Vehicle::count() === 0) {
                    \Illuminate\Support\Facades\Artisan::call('db:seed', [
                        '--class' => 'Database\\Seeders\\MasterDataSeeder',
                        '--force' => true
                    ]);
                    \Illuminate\Support\Facades\Log::info('Auto-seeded master data tables');
                }
                
                // Auto-seed payment settings if empty
                if (\App\Models\PaymentSetting::count() === 0) {
                    \Illuminate\Support\Facades\Artisan::call('db:seed', [
                        '--class' => 'Database\\Seeders\\PaymentSettingSeeder',
                        '--force' => true
                    ]);
                    \Illuminate\Support\Facades\Log::info('Auto-seeded payment settings');
                }
            } catch (\Exception $e) {
                // Silently fail if database not ready yet
                \Illuminate\Support\Facades\Log::warning('Could not auto-seed data: ' . $e->getMessage());
            }
        }
    }
}
