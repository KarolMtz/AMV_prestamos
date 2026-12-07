<?php

namespace App\Policies;

use App\Models\Client;
use App\Models\User;

class ClientPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isAdmin()
            || ($user->isCollector()
                && $user->status === 'active'
                && $user->collector_id !== null);
    }

    public function view(User $user, Client $client): bool
    {
        return $user->isAdmin()
            || ($user->isCollector()
                && $user->status === 'active'
                && $user->collector_id === $client->collector_id);
    }

    public function create(User $user): bool
    {
        return $user->isCollector()
            && $user->status === 'active'
            && $user->collector_id !== null;
    }

    public function update(User $user, Client $client): bool
    {
        return $user->isCollector()
            && $user->status === 'active'
            && $user->collector_id === $client->collector_id;
    }
}