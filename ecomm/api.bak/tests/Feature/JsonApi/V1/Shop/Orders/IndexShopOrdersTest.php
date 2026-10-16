<?php

namespace Tests\Feature\JsonApi\V1\Shop\Orders;

use App\Models\Order;
use Illuminate\Support\Collection;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Passport\Passport;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class IndexShopOrdersTest extends TestCase
{
    use RefreshDatabase;

    private Order $order;

    private Collection $orders;

    private string $route;

    public function setUp(): void
    {
        parent::setUp();

        $this->order = Order::factory()
            ->forUser()
            ->create();

        $this->route = route('v1.shop.orders.index');
    }

    #[Test]
    public function auth_user_can_index_their_own_shop_orders(): void
    {
        // $this->withoutExceptionHandling();

        Order::factory()
            ->forUser()
            ->create();

        $user = $this->order->user;

        Passport::actingAs($user, [], 'api');

        $response = $this->jsonApi()
            ->get($this->route)
            // ->dump()
            ->assertStatus(200)
            ->assertJsonCount(1, 'data');

        $response->assertJsonStructure(static::jsonApiStructureIndexRelated());
    }

    #[Test]
    public function guest_user_can_not_index_any_shop_orders(): void
    {
        // $this->withoutExceptionHandling();

        $response = $this->jsonApi()
            ->get($this->route)
            // ->dump()
            ->assertStatus(401);
    }
}
