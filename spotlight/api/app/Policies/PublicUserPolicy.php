<?php

namespace App\Policies;

use App\Models\User;
use App\Jsonapi\Proxies\Models\PublicUser as ProxyUser;
use Illuminate\Auth\Access\Response;

class PublicUserPolicy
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
        return true;
    }
}
