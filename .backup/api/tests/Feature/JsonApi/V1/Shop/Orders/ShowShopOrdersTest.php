<?php

namespace Tests\Feature\JsonApi\V1\Shop\Orders;

use App\Models\Order;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Passport\Passport;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class ShowShopOrdersTest extends TestCase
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

        $this->route = route('v1.shop.orders.show', $this->order);
    }

    #[Test]
    public function auth_user_can_read_their_own_shop_orders(): void
    {
        // $this->withoutExceptionHandling();

        $user = $this->order->user;

        Passport::actingAs($user, [], 'api');

        $response = $this->jsonApi()
            ->get($this->route)
            // ->dump()
            ->assertStatus(200);

        $response->assertJsonStructure(static::jsonApiStructure());
    }

    #[Test]
    public function auth_user_can_not_read_another_users_shop_orders(): void
    {
        // $this->withoutExceptionHandling();

        $user = User::factory()->create();

        Passport::actingAs($user, [], 'api');

        $response = $this->jsonApi()
            ->get($this->route)
            // ->dump()
            ->assertStatus(404);
    }

    #[Test]
    public function guest_user_can_not_read_any_shop_orders(): void
    {
        // $this->withoutExceptionHandling();

        $response = $this->jsonApi()
            ->get($this->route)
            // ->dump()
            ->assertStatus(401);
    }
}
