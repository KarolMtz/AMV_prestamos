<?php

use App\Models\Client;
use App\Models\Collector;
use App\Models\User;

it('shows all clients to an admin', function () {
    $admin = User::factory()->create([
        'role' => User::ROLE_ADMIN,
        'collector_id' => null,
        'status' => 'active',
    ]);

    $collector = Collector::factory()->create();

    $client = Client::factory()->create([
        'collector_id' => $collector->id,
    ]);

    $this->actingAs($admin)
        ->get(route('clients.index'))
        ->assertOk()
        ->assertSee($client->name);
});

it('shows a collector only their own clients', function () {
    $ownCollector = Collector::factory()->create();
    $otherCollector = Collector::factory()->create();

    $user = User::factory()->create([
        'role' => User::ROLE_COLOCADOR,
        'collector_id' => $ownCollector->id,
        'status' => 'active',
    ]);

    $ownClient = Client::factory()->create([
        'collector_id' => $ownCollector->id,
        'name' => 'Cliente propio de prueba',
    ]);

    $otherClient = Client::factory()->create([
        'collector_id' => $otherCollector->id,
        'name' => 'Cliente ajeno de prueba',
    ]);

    $this->actingAs($user)
        ->get(route('clients.index'))
        ->assertOk()
        ->assertSee($ownClient->name)
        ->assertDontSee($otherClient->name);
});

it('denies access to a collector without an assigned collector profile', function () {
    $user = User::factory()->create([
        'role' => User::ROLE_COLOCADOR,
        'collector_id' => null,
        'status' => 'active',
    ]);

    $this->actingAs($user)
        ->get(route('clients.index'))
        ->assertForbidden();
});