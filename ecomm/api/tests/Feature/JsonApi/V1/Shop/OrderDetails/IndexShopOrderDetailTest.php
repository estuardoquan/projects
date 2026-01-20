<?php

namespace Tests\Feature\JsonApi\V1\Shop\OrderDetails;

use App\Models\Order;
use App\Models\OrderDetail;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Passport\Passport;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class IndexShopOrderDetailTest extends TestCase
{
    use RefreshDatabase;

    private OrderDetail $order_detail;

    private string $route;

    public function setUp(): void
    {
        parent::setUp();

        $this->order_detail = OrderDetail::factory()
            ->for(Order::factory()->forUser())
            ->forProduct()
            ->hasPlus()
            ->create();

        $this->route = route('v1.shop.order-details.index');
    }

    #[Test]
    public function auth_user_can_index_their_own_shop_order_details(): void
    {
        // $this->withoutExceptionHandling();

        OrderDetail::factory()
            ->for(Order::factory()->forUser())
            ->forProduct()
            ->hasPlus()
            ->create();

        $user = $this->order_detail->order->user;

        Passport::actingAs($user, [], 'api');

        $response = $this->jsonApi()
            ->get($this->route)
            // ->dump()
            ->assertStatus(200)
            ->assertJsonCount(1, 'data');

        $response->assertJsonStructure(static::jsonApiStructureIndexRelated());
    }

    #[Test]
    public function guest_user_can_not_index_any_shop_order_details(): void
    {
        // $this->withoutExceptionHandling();

        $response = $this->jsonApi()
            ->get($this->route)
            // ->dump()
            ->assertStatus(401);
    }
}
