<?php

namespace App\JsonApi\Proxies;

use App\Models\Subcategory;
use LaravelJsonApi\Eloquent\Proxy;

class ShopSubcategory extends Proxy
{

    /**
     * ShopSubcategory constructor.
     *
     * @param Subcategory|null $subcategory
     */
    public function __construct(?Subcategory $subcategory)
    {
        parent::__construct($subcategory ?: new Subcategory());
    }
}
