<?php

namespace App\Policies;

use App\JsonApi\Proxies\Models\PublicFile;
use App\Models\User;
use App\Jsonapi\Proxies\Models\PublicPost as Proxy;
use Illuminate\Auth\Access\Response;
use LaravelJsonApi\Core\Store\LazyRelation;

class PublicPostPolicy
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
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return true;
    }

    /**
     * Determine whether the user can create models.
     */
    public function update(User $user, Proxy $proxy): bool
    {
        return $user->is($proxy->user);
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

    public function viewUser(User $user, Proxy $proxy): bool
    {
        return true;
    }

    public function viewFiles(User $user, Proxy $proxy): bool
    {
        return true;
    }

    public function attachFiles(User $user, Proxy $proxy, LazyRelation $relation)
    {
        $check = $relation->collect()
            ->every(function (PublicFile $f) use ($user) {
                return $user->is($f->user);
            });

        return $user->is($proxy->user) && $check;
    }
}
