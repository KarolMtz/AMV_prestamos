<?php

test('public registration page is unavailable', function () {
    $this->get('/register')->assertNotFound();
});

test('public registration does not create an account', function () {
    $this->post('/register', [
        'name' => 'Test User',
        'email' => 'test@example.com',
        'password' => 'password',
        'password_confirmation' => 'password',
    ])->assertNotFound();

    $this->assertDatabaseMissing('users', [
        'email' => 'test@example.com',
    ]);
});