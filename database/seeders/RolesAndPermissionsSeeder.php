<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolesAndPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        // صلاحيات افتراضية
        $permissions = ['create tours', 'edit tours', 'delete tours', 'view bookings', 'manage users'];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // أدوار أساسية
        $roles = ['admin', 'provider', 'user'];
        foreach ($roles as $role) {
            $r = Role::firstOrCreate(['name' => $role]);
            if ($role === 'admin') {
                $r->givePermissionTo($permissions);
            }
        }
    }
}
