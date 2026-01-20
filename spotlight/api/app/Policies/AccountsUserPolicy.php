<?php

namespace App\Policies;

use App\Models\User;
use App\Jsonapi\Proxies\Models\AccountsUser as ProxyUser;

class AccountsUserPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return true;
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, ProxyUser $proxy): bool
    {
        return $user->is($proxy->toBase());
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(?User $user): bool
    {
        return true;
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, ProxyUser $proxy): bool
    {
        return $user->is($proxy->toBase());
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, ProxyUser $proxy): bool
    {
        return $user->is($proxy->toBase());
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, ProxyUser $proxy): bool
    {
        return false;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, ProxyUser $proxy): bool
    {
        return false;
    }
}
