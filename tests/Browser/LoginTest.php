<?php

use App\Models\User;
use Illuminate\Support\Facades\Auth;

it('log in a user', function () {
    // When I visit the registrationn page
    $user = User::factory()->create(['password' => 'password123']);
    visit('/login')

        ->fill('email', $user->email)
        ->fill('password', 'password123')
        ->click('@login-button')
        ->assertPathIs('/');

    $this->assertAuthenticated();
});

it('log out a user', function () {
    
    $user = User::factory()->create();

    $this->actingAs($user);
    visit('/')
        ->click('Logout');
    $this->assertGuest();
});
