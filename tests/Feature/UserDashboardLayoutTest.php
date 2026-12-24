<?php

use App\Models\User;

it('renders the refreshed dashboard with mobile navigation for signed-in users', function () {
    $user = User::factory()->create(['name' => 'Ayesha Rahman']);

    $response = $this->actingAs($user)->get(route('user.dashboard'));

    $response->assertOk();
    $response->assertSee('স্বাগতম, Ayesha Rahman');
    $response->assertSee('বইয়ের সংগ্রহ');
    $response->assertSee('aria-label="Mobile navigation"', false);
    $response->assertSee('লাইব্রেরি');
});
