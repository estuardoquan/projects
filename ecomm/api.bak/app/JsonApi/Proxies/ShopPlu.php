<?php

namespace App\JsonApi\Proxies;

use App\Models\Plu;
use LaravelJsonApi\Eloquent\Proxy;

class ShopPlu extends Proxy
{

    /**
     * ShopPlu constructor.
     *
     * @param Plu|null $plu
     */
    public function __construct(?Plu $plu)
    {
        parent::__construct($plu ?: new Plu());
    }
}
