<?php

namespace App\JsonApi\Proxies;

use App\Models\Provider;
use LaravelJsonApi\Eloquent\Proxy;

class ShopProvider extends Proxy
{

    /**
     * ShopProvider constructor.
     *
     * @param Provider|null $Provider
     */
    public function __construct(?Provider $provider)
    {
        parent::__construct($provider ?: new Provider());
    }
}
