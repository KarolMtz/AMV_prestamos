<?php

namespace App\Policies;

use App\Models\CapitalAssignment;
use App\Models\User;

class CapitalAssignmentPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isAdmin()
            || ($user->isCollector()
                && $user->status === 'active'
                && $user->collector_id !== null);
    }

    public function view(User $user, CapitalAssignment $assignment): bool
    {
        return $user->isAdmin()
            || ($user->isCollector()
                && $user->status === 'active'
                && $user->collector_id === $assignment->collector_id);
    }

    public function create(User $user): bool
    {
        return $user->isAdmin();
    }

    public function updateStatus(User $user, CapitalAssignment $assignment): bool
    {
        return $user->isAdmin()
            && $assignment->estatus !== CapitalAssignment::STATUS_RECONCILED;
    }
}