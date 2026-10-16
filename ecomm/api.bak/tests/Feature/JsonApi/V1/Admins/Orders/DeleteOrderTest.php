<?php

namespace Tests\Feature\JsonApi\V1\Admins\Orders;

use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Passport\Passport;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class DeleteOrderTest extends TestCase
{
    use RefreshDatabase;

    private Order $order;

    private OrderDetail $order_detail;

    private string $route;

    public function setUp(): void
    {
        parent::setUp();

        $this->order = Order::factory()
            ->forUser()
            ->create();

        $this->order_detail = OrderDetail::factory()
            ->for($this->order)
            ->forProduct()
            ->hasPlus()
            ->create();


        $this->route = route('v1.admins.orders.destroy', $this->order);
    }

    #[Test]
    public function admin_user_can_delete_any_shop_order(): void
    {
        // $this->withoutExceptionHandling();

        Passport::actingAs($this->admin, [], 'api');

        $this->jsonApi()
            ->delete($this->route)
            // ->dump()
            ->assertStatus(204);

        $this->assertDatabaseMissing('orders', [
            'id' => $this->order->id,
            'user_id' => $this->order->user->id,
        ]);

        $this->assertDatabaseMissing('order_details', [
            'id' => $this->order_detail,
            'order_id' => $this->order->id,
        ]);

        $this->assertDatabaseMissing('model_has_plus', [
            'model_type' => OrderDetail::class,
            'model_id' => $this->order_detail->id,
        ]);
    }

    #[Test]
    public function auth_user_can_not_delete_any_shop_order(): void
    {
        // $this->withoutExceptionHandling();

        $user = User::factory()->create();

        Passport::actingAs($user, [], 'api');

        $this->jsonApi()
            ->delete($this->route)
            // ->dump()
            ->assertStatus(403);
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
