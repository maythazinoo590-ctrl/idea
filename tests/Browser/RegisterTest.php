<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Auth;

// test('the application returns a successful response', function () {
//     $response = $this->get('/');
//     $response->assertStatus(200);
// });
// it('return a successful response', function () {
//     visit('/')->assertSee('Welcome')->debug();
// });
it('registers a user', function () {
    // When I visit the registrationn page
    visit('/register')
        ->fill('name', 'John Doe')
        ->fill('email', 'johndoe@gmail.com')
        ->fill('password', 'password123')
        ->click('Create Account')
        ->assertPathIs('/');

    $this->assertAuthenticated();

    expect(Auth::user())->toMatchArray([
        'name' => 'John Doe',
        'email' => 'johndoe@gmail.com',
    ]);
});

it('require a valid email', function () {
 
    visit('/register')
        ->fill('name', 'John Doe')
        ->fill('email', 'johndoe@gmail.com')
        ->fill('password', 'password123')
        ->click('Create Account')
        ->assertPathIs('/');

 
});