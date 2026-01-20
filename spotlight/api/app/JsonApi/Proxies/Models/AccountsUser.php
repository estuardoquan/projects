<?php

namespace App\JsonApi\Proxies\Models;

use App\Models\User;
use LaravelJsonApi\Eloquent\Proxy;

class AccountsUser extends Proxy
{
    /**
     * UserAccount constructor.
     *
     * @param User|null $user
     */
    public function __construct(?User $user)
    {
        parent::__construct($user ?: new User());
    }
}
