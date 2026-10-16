<?php

namespace App\JsonApi\Proxies;

use App\Models\Department;
use LaravelJsonApi\Eloquent\Proxy;

class ShopDepartment extends Proxy
{

    /**
     * ShopDepartment constructor.
     *
     * @param Department|null $department
     */
    public function __construct(?Department $department)
    {
        parent::__construct($department ?: new Department());
    }
}
