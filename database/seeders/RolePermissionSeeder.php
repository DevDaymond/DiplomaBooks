<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $permissionRegistrar = app(PermissionRegistrar::class);
        $permissionRegistrar->forgetCachedPermissions();

        $permissionNames = [
            'dashboard.view',
            'books.view',
            'books.create',
            'books.update',
            'books.delete',
            'books.download',
            'users.view',
            'users.create',
            'users.update',
            'users.delete',
            'departments.view',
            'departments.create',
            'departments.update',
            'departments.delete',
            'roles.view',
            'roles.create',
            'roles.update',
            'roles.delete',
            'permissions.view',
            'permissions.create',
            'permissions.update',
            'permissions.delete',
        ];

        foreach ($permissionNames as $permissionName) {
            Permission::findOrCreate($permissionName, 'web');
        }

        $adminPermissions = array_values(array_filter(
            $permissionNames,
            fn (string $permissionName): bool => ! str_starts_with($permissionName, 'roles.')
                && ! str_starts_with($permissionName, 'permissions.'),
        ));

        $roles = [
            'user' => [
                'dashboard.view',
                'books.view',
                'books.download',
            ],
            'admin' => $adminPermissions,
            'super-admin' => $permissionNames,
        ];

        foreach ($roles as $roleName => $rolePermissions) {
            Role::findOrCreate($roleName, 'web')->syncPermissions($rolePermissions);
        }

        $permissionRegistrar->forgetCachedPermissions();
    }
}
