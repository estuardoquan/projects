<?php

namespace App\JsonApi\Proxies;

use App\Models\Product;
use LaravelJsonApi\Eloquent\Proxy;

class ShopProduct extends Proxy
{

    /**
     * ShopProduct constructor.
     *
     * @param Product|null $product
     */
    public function __construct(?Product $product)
    {
        parent::__construct($product ?: new Product());
    }
}
