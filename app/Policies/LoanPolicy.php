<?php

namespace App\Policies;

use App\Models\Loan;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class LoanPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->isAdmin()
            || ($user->isCollector()
                && $user->status === 'active'
                && $user->collector_id !== null);
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Loan $loan): bool
    {
        return $user->isAdmin()
            || ($user->isCollector()
                && $user->status === 'active'
                && $user->collector_id === $loan->collector_id);
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->isCollector()
            && $user->status === 'active'
            && $user->collector_id !== null;
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Loan $loan): bool
    {
        return $user->isCollector()
            && $user->status === 'active'
            && $user->collector_id === $loan->collector_id
            && $loan->estatus === Loan::STATUS_ACTIVE;
    }

    public function cancel(User $user, Loan $loan): bool
    {
        return $this->update($user, $loan);
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Loan $loan): bool
    {
        return false;
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Loan $loan): bool
    {
        return false;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Loan $loan): bool
    {
        return false;
    }

    public function approveByCompany(User $user, Loan $loan): bool
    {
        return $user->isAdmin()
            && $user->status === 'active'
            && $loan->estatus === Loan::STATUS_PENDING_COMPANY;
    }

    public function approveByCollector(User $user, Loan $loan): bool
    {
        return $user->isCollector()
            && $user->status === 'active'
            && $user->collector_id === $loan->collector_id
            && $loan->estatus === Loan::STATUS_PENDING_COLLECTOR;
    }
}
