<?php

namespace App\JsonApi\Proxies;

use App\Models\Category;
use LaravelJsonApi\Eloquent\Proxy;

class ShopCategory extends Proxy
{

    /**
     * ShopCategory constructor.
     *
     * @param Category|null $Category
     */
    public function __construct(?Category $category)
    {
        parent::__construct($category ?: new Category());
    }
}
