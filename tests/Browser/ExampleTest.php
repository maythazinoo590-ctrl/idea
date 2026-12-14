<?php

// test('the application returns a successful response', function () {
//     $response = $this->get('/');

//     $response->assertStatus(200);
// });

it('return a successful response', function () {
    visit('/')->assertSee('Welcome')->debug();
});
