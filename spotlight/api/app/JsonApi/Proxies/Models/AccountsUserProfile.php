<?php

namespace App\JsonApi\Proxies\Models;

use App\Models\UserProfile;
use LaravelJsonApi\Eloquent\Proxy;

class AccountsUserProfile extends Proxy
{

    /**
     * UserAccount constructor.
     *
     * @param User|null $user
     */
    public function __construct(?UserProfile $user_profile)
    {
        parent::__construct($user_profile ?: new UserProfile());
    }
}
