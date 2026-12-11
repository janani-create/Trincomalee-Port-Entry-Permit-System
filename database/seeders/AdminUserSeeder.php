<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $password = config('app.seed_user_password');

        if (!$password) {
            $this->command?->warn('Skipping demo admin users. Set SEED_USER_PASSWORD in .env to seed local demo accounts.');
            return;
        }

        // Check if admin already exists
        if (!User::where('email', 'admin@slpa.lk')->exists()) {
            User::create([
                'name' => 'Super Admin',
                'email' => 'admin@slpa.lk',
                'password' => Hash::make($password),
                'role' => 'super-admin',
                'is_super_admin' => true,
                'email_verified_at' => now(),
            ]);
        }

        // Create a regular admin if needed
        if (!User::where('email', 'clerk@slpa.lk')->exists()) {
            User::create([
                'name' => 'Clerk User',
                'email' => 'clerk@slpa.lk',
                'password' => Hash::make($password),
                'role' => 'clerk',
                'is_super_admin' => false,
                'email_verified_at' => now(),
            ]);
        }
    }
}
