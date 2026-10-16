<?php

namespace App\JsonApi\Proxies;

use App\Models\ProductVariant;
use LaravelJsonApi\Eloquent\Proxy;

class ShopProductVariant extends Proxy
{

    /**
     * ShopProductVariant constructor.
     *
     * @param ProductVariant|null $variant
     */
    public function __construct(?ProductVariant $variant)
    {
        parent::__construct($variant ?: new ProductVariant());
    }
}
