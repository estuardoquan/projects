<?php

namespace Tests\Feature\JsonApi\V1\Shop\OrderDetails;

use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Passport\Passport;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class ShowShopOrderDetailsTest extends TestCase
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

        $this->route = route('v1.shop.order-details.show', $this->order_detail);
    }

    #[Test]
    public function auth_user_can_read_their_own_shop_order_details(): void
    {
        // $this->withoutExceptionHandling();

        $user = $this->order_detail->order->user;

        Passport::actingAs($user, [], 'api');

        $response = $this->jsonApi()
            ->get($this->route)
            // ->dump()
            ->assertStatus(200);

        $response->assertJsonStructure(static::jsonApiStructureRelated());
    }

    #[Test]
    public function auth_user_can_not_read_another_users_shop_order_details(): void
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
    public function guest_user_can_not_read_any_shop_order_details(): void
    {
        // $this->withoutExceptionHandling();

        $response = $this->jsonApi()
            ->get($this->route)
            // ->dump()
            ->assertStatus(401);
    }
}
