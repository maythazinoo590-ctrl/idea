<?php

declare(strict_types=1);

// test('the application returns a successful response', function () {
//     $response = $this->get('/');
//     $response->assertStatus(200);
// });
// it('return a successful response', function () {
//     visit('/')->assertSee('Welcome')->debug();
// });
it('registers a user', function () {
    // When I visit the registrationn page
    visit('/register')->debug();

    // And I fil out and submit the form

    // Then I shoul have an account

    // And I ahould be signed in

    // And I should be on the idea page
});
