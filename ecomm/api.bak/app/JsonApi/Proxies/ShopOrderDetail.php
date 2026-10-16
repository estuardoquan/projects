<?php

namespace App\JsonApi\Proxies;

use App\Models\OrderDetail;
use LaravelJsonApi\Eloquent\Proxy;

class ShopOrderDetail extends Proxy
{

    /**
     * ShopOrderDetail constructor.
     *
     * @param OrderDetail|null $order_detail
     */
    public function __construct(?OrderDetail $order_detail)
    {
        parent::__construct($order_detail ?: new OrderDetail());
    }
}
