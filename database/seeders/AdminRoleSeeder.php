<?php

namespace Database\Seeders;

use App\Models\AdminRole;
use App\Models\User;
use Illuminate\Database\Seeder;

class AdminRoleSeeder extends Seeder
{
    public function run(): void
    {
        $superAdminConfig = config('admin_permissions.roles.super_admin', []);
        $superAdmin = AdminRole::updateOrCreate(
            ['slug' => 'super_admin'],
            [
                'name' => $superAdminConfig['name'] ?? 'Super Admin',
                'description' => $superAdminConfig['desc'] ?? 'Full administrative access across entire platform and settings',
                'permissions' => $superAdminConfig['permissions'] ?? ['*'],
                'is_system' => true,
            ]
        );
        User::where('role', 'admin')->whereNull('admin_role_id')->update([
            'admin_role_id' => $superAdmin->id,
            'is_staff_active' => true,
        ]);
    }
}
