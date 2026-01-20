<?php

namespace App\JsonApi\Proxies\Models;

use App\Models\User;
use LaravelJsonApi\Eloquent\Proxy;

class PublicUser extends Proxy
{

    /**
     * PublicPost constructor.
     *
     * @param Post|null $user
     */
    public function __construct(?User $user)
    {
        parent::__construct($user ?: new User());
    }
}
