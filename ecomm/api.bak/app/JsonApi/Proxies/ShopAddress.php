<?php

namespace App\JsonApi\Proxies;

use App\Models\Address;
use LaravelJsonApi\Eloquent\Proxy;

class ShopAccount extends Proxy
{

    /**
     * ShopAccount constructor.
     *
     * @param Address|null $user
     */
    public function __construct(?Address $user)
    {
        parent::__construct($user ?: new Address());
    }
}
