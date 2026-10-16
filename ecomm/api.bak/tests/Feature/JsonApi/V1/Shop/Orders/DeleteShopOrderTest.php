<?php

namespace Tests\Feature\JsonApi\V1\Shop\Orders;

use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Passport\Passport;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class DeleteShopOrderTest extends TestCase
{
    use RefreshDatabase;

    private Order $order;

    private string $route;

    public function setUp(): void
    {
        parent::setUp();

        $this->order = Order::factory()
            ->forUser()
            ->has(
                OrderDetail::factory()
                    ->forProduct()
                    ->hasPlus()
            )->create();

        $this->route = route('v1.shop.orders.destroy', $this->order);
    }

    #[Test]
    public function auth_user_can_delete_his_own_shop_order(): void
    {
        $this->withoutExceptionHandling();

        $user = $this->order->user;

        Passport::actingAs($user, [], 'api');

        $this->jsonApi()
            ->delete($this->route)
            // ->dump()
            ->assertStatus(204);

        $this->assertDatabaseMissing('orders', [
            'id' => $this->order->id,
            'user_id' => $this->order->user->id,
        ]);

        $this->assertDatabaseMissing('order_details', [
            'order_id' => $this->order->id,
        ]);
    }

    #[Test]
    public function auth_user_can_not_delete_another_users_shop_order(): void
    {
        // $this->withoutExceptionHandling();

        $user = User::factory()->create();

        Passport::actingAs($user, [], 'api');

        $this->jsonApi()
            ->delete($this->route)
            // ->dump()
            ->assertStatus(404);
    }

    #[Test]
    public function guest_user_can_not_delete_any_shop_order(): void
    {
        // $this->withoutExceptionHandling();
        $this->jsonApi()
            ->delete($this->route)
            // ->dump()
            ->assertStatus(401);
    }
}
