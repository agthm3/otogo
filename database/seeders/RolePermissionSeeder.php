<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolePermissionSeeder extends Seeder
{
    public const PERMISSIONS = [
        'driver.operate',
        'admin.access',
        'admin.verifications.manage',
        'admin.departures.moderate',
        'admin.catalog.manage',
        'admin.reports.manage',
        'admin.users.manage',
    ];

    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        foreach (self::PERMISSIONS as $permission) {
            Permission::findOrCreate($permission, 'web');
        }

        Role::findOrCreate('passenger', 'web');

        $driverRole = Role::findOrCreate('driver', 'web');
        $driverRole->syncPermissions(['driver.operate']);

        $adminRole = Role::findOrCreate('admin', 'web');
        $adminRole->syncPermissions(self::PERMISSIONS);
    }
}
