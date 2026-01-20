<?php

namespace Tests\Feature\JsonApi\V1\Admins\OrderDetails;

use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Passport\Passport;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class DeleteOrderDetailTest extends TestCase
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

        $this->route = route('v1.admins.order-details.destroy', $this->order_detail);
    }

    #[Test]
    public function admin_user_can_delete_any_order_details(): void
    {
        // $this->withoutExceptionHandling();

        Passport::actingAs($this->admin, [], 'api');

        $this->jsonApi()
            ->delete($this->route)
            // ->dump()
            ->assertStatus(204);

        $this->assertDatabaseMissing('order_details', [
            'id' => $this->order_detail->id,
            'order_id' => $this->order_detail->order->id,
            'product_id' => $this->order_detail->product->id,
        ]);

        $this->assertDatabaseMissing('model_has_plus', [
            'model_type' => OrderDetail::class,
            'model_id' => $this->order_detail->id,
        ]);
    }

    #[Test]
    public function auth_user_can_not_delete_any_order_details(): void
    {
        // $this->withoutExceptionHandling();

        $user = $this->order_detail->order->user;

        Passport::actingAs($user, [], 'api');

        $this->jsonApi()
            ->delete($this->route)
            // ->dump()
            ->assertStatus(403);
    }

    #[Test]
    public function guest_user_can_not_delete_any_order_details(): void
    {
        // $this->withoutExceptionHandling();
        $this->jsonApi()
            ->delete($this->route)
            // ->dump()
            ->assertStatus(401);
    }
}
