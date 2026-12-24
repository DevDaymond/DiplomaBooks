<?php

use App\Models\Department;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

it('renders the redesigned profile and study settings', function () {
    $user = User::factory()->create();
    Department::create(['name' => 'কম্পিউটার', 'code' => 'CST']);

    $response = $this->actingAs($user)->get(route('profile.edit'));

    $response->assertOk();
    $response->assertSee('প্রোফাইল ও সেটিংস');
    $response->assertSee('টেকনোলজি / বিভাগ');
    $response->assertSee('বর্তমান পর্ব');
    $response->assertSee('/profile/photo', false);
});

it('saves the user study preferences with their profile information', function () {
    $user = User::factory()->create();
    $department = Department::create(['name' => 'কম্পিউটার', 'code' => 'CST']);

    $response = $this->actingAs($user)->patch(route('profile.update'), [
        'name' => 'Updated Student',
        'email' => $user->email,
        'department_id' => $department->id,
        'semester' => 6,
    ]);

    $response->assertSessionHasNoErrors();
    $response->assertRedirect(route('profile.edit'));
    expect($user->refresh()->department_id)->toBe($department->id);
    expect($user->semester)->toBe(6);
});

it('stores an uploaded profile photo on the public disk', function () {
    Storage::fake('public');
    $user = User::factory()->create();

    $response = $this->actingAs($user)->post(route('profile.photo.update'), [
        'profile_photo' => UploadedFile::fake()->create('avatar.png', 10)->mimeType('image/png'),
    ]);

    $response->assertSessionHasNoErrors();
    $response->assertRedirect(route('profile.edit'));
    expect($user->refresh()->profile_photo_path)->toStartWith('profile-photos/'.$user->id.'/');
    Storage::disk('public')->assertExists($user->profile_photo_path);
});

it('rejects non-image profile photo uploads', function () {
    Storage::fake('public');
    $user = User::factory()->create();

    $response = $this->actingAs($user)->post(route('profile.photo.update'), [
        'profile_photo' => UploadedFile::fake()->create('avatar.pdf', 20, 'application/pdf'),
    ]);

    $response->assertSessionHasErrors('profile_photo');
    expect($user->refresh()->profile_photo_path)->toBeNull();
});

it('removes the current profile photo from storage', function () {
    Storage::fake('public');
    $user = User::factory()->create();
    $photoPath = UploadedFile::fake()->create('avatar.png', 10)
        ->mimeType('image/png')
        ->store('profile-photos/'.$user->id, 'public');
    $user->update(['profile_photo_path' => $photoPath]);

    $response = $this->actingAs($user)->delete(route('profile.photo.destroy'));

    $response->assertRedirect(route('profile.edit'));
    expect($user->refresh()->profile_photo_path)->toBeNull();
    Storage::disk('public')->assertMissing($photoPath);
});
