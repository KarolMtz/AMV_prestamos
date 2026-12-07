<?php

use App\Models\User;

it('allows an admin to view the collectors page', function () {
    $admin = User::factory()->create([
        'role' => User::ROLE_ADMIN,
    ]);

    $this->actingAs($admin)
        ->get(route('collectors.index'))
        ->assertOk();
});

it('prevents a collector from viewing the admin collectors page', function () {
    $collector = User::factory()->create([
        'role' => User::ROLE_COLOCADOR,
    ]);

    $this->actingAs($collector)
        ->get(route('collectors.index'))
        ->assertForbidden();
});

it('does not allow a collector to change their role through profile update', function () {
    $collector = User::factory()->create([
        'role' => User::ROLE_COLOCADOR,
        'collector_id' => null,
    ]);

    $this->actingAs($collector)
        ->patch(route('profile.update'), [
            'name' => 'Colocador actualizado',
            'email' => $collector->email,
            'role' => User::ROLE_ADMIN,
            'collector_id' => 999,
        ])
        ->assertRedirect(route('profile.edit'));

    expect($collector->fresh()->role)->toBe(User::ROLE_COLOCADOR);
    expect($collector->fresh()->collector_id)->toBeNull();
});