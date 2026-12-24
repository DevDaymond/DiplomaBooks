<?php

use App\Models\User;
use Spatie\Permission\Models\Role;

it('shows login only once to guests', function () {
    $response = $this->get('/');

    $response->assertOk();
    $response->assertSee('রেজিস্ট্রেশন');
    expect(substr_count($response->getContent(), 'লগইন'))->toBe(1);
    $response->assertDontSee('অ্যাডমিন প্যানেল');
});

it('shows the admin panel link to admins and super admins', function (string $roleName) {
    $role = Role::findOrCreate($roleName, 'web');
    $user = User::factory()->create();
    $user->assignRole($role);

    $response = $this->actingAs($user)->get('/');

    $response->assertOk();
    $response->assertSee('অ্যাডমিন প্যানেল');
})->with(['admin', 'super-admin']);

it('hides the admin panel link from regular users', function () {
    $role = Role::findOrCreate('user', 'web');
    $user = User::factory()->create();
    $user->assignRole($role);

    $response = $this->actingAs($user)->get('/');

    $response->assertOk();
    $response->assertDontSee('অ্যাডমিন প্যানেল');
});
