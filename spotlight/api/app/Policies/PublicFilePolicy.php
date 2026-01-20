<?php

namespace App\Policies;

use App\Models\User;
use App\Jsonapi\Proxies\Models\PublicFile as Proxy;
use Illuminate\Auth\Access\Response;

class PublicFilePolicy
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
    public function view(User $user, Proxy $proxy): bool
    {
        return true;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Proxy $proxy): bool
    {
        return $user->is($proxy->user);
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Proxy $proxy): bool
    {
        return false;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Proxy $proxy): bool
    {
        return false;
    }
}
