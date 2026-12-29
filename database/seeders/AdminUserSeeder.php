<?php

namespace Database\Seeders;

use App\Models\AdminRole;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->call(AdminRoleSeeder::class);

        $adminEmail = trim((string) (config('app.admin_email') ?: env('ADMIN_EMAIL', '')));
        $adminPassword = (string) (config('app.admin_password') ?: env('ADMIN_PASSWORD', ''));
        if ($adminEmail === '' || strlen($adminPassword) < 8) {
            $this->command?->warn('Skipping AdminUserSeeder: set ADMIN_EMAIL and a strong ADMIN_PASSWORD (min 8 chars) in .env.');
            return;
        }
        $superAdminRole = AdminRole::where('slug', 'super_admin')->first();

        User::updateOrCreate(
            ['email' => $adminEmail],
            [
                'name' => 'Admin',
                'password' => Hash::make($adminPassword),
                'role' => 'admin',
                'is_staff_active' => true,
                'email_verified_at' => now(),
                'is_verified' => true,
                'verification_status' => 'verified',
                'verified_at' => now(),
                'admin_role_id' => $superAdminRole?->id,
            ]
        );
    }
}
