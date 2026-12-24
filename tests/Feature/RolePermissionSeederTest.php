<?php

use Database\Seeders\RolePermissionSeeder;
use Spatie\Permission\Models\Role;

test('role permission seeder creates roles and assigns least-privilege permissions', function () {
    $this->seed(RolePermissionSeeder::class);
    $this->seed(RolePermissionSeeder::class);

    $userRole = Role::findByName('user', 'web');
    $adminRole = Role::findByName('admin', 'web');
    $superAdminRole = Role::findByName('super-admin', 'web');

    expect($userRole->hasPermissionTo('books.view'))->toBeTrue();
    expect($userRole->hasPermissionTo('books.delete'))->toBeFalse();
    expect($adminRole->hasPermissionTo('books.delete'))->toBeTrue();
    expect($adminRole->hasPermissionTo('roles.create'))->toBeFalse();
    expect($superAdminRole->hasPermissionTo('permissions.delete'))->toBeTrue();

    $this->assertDatabaseCount('roles', 3);
    $this->assertDatabaseCount('permissions', 22);
});
