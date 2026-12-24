<?php

use App\Models\Department;
use App\Models\User;
use Database\Seeders\DepartmentSeeder;

test('registration screen can be rendered', function () {
    $response = $this->get(route('register'));

    $response->assertOk();
    $response->assertSee('কোনো টেকনোলজি পাওয়া যায়নি');
});

test('registration screen loads departments from the database', function () {
    Department::create([
        'name' => 'কম্পিউটার',
        'code' => 'CST',
    ]);

    $response = $this->get(route('register'));

    $response->assertOk();
    $response->assertSee('কম্পিউটার (CST)');
});

test('default departments can be seeded', function () {
    $this->seed(DepartmentSeeder::class);

    $this->assertDatabaseHas('departments', [
        'name' => 'কম্পিউটার',
        'code' => 'CST',
    ]);
});

test('new users can register', function () {
    $response = $this->post(route('register'), [
        'name' => 'Test User',
        'email' => 'test@example.com',
        'password' => 'password',
        'password_confirmation' => 'password',
    ]);

    $this->assertAuthenticated();
    expect(User::where('email', 'test@example.com')->firstOrFail()->hasRole('user'))->toBeTrue();
    $response->assertRedirect(route('user.dashboard', absolute: false));
});

test('new users can register with their department and semester', function () {
    $department = Department::create([
        'name' => 'কম্পিউটার',
        'code' => 'CST',
    ]);

    $response = $this->post(route('register'), [
        'name' => 'Student User',
        'email' => 'student@example.com',
        'department' => 'CST',
        'semester' => 6,
        'password' => 'password',
        'password_confirmation' => 'password',
    ]);

    $response->assertRedirect(route('user.dashboard', absolute: false));
    $user = User::where('email', 'student@example.com')->firstOrFail();
    expect($user->department_id)->toBe($department->id);
    expect($user->semester)->toBe(6);
});
