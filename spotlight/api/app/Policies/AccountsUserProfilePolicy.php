<?php

namespace App\Policies;

use App\JsonApi\Proxies\Models\AccountsUserProfile as Profile;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class AccountsUserProfilePolicy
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
    public function view(User $user, Profile $profile): bool
    {
        return $user->is($profile->user);
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Profile $profile): bool
    {
        return $user->is($profile->user);
    }
}
