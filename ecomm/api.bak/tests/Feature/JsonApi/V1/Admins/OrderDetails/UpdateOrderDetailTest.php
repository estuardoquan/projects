<?php

namespace Tests\Feature\JsonApi\V1\Admins\OrderDetails;

use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Passport\Passport;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class UpdateOrderDetailTest extends TestCase
{
    use RefreshDatabase;

    private OrderDetail $order_detail;

    private User $user;

    private string $route;

    public function setUp(): void
    {
        parent::setUp();

        $this->order_detail =  OrderDetail::factory()
            ->for(Order::factory()->forUser())
            ->forProduct()
            ->hasPlus()
            ->create();

        $this->user = $this->order_detail->order->user;

        $this->route = route('v1.admins.order-details.update', $this->order_detail);
    }

    #[Test]
    public function admin_user_can_update_order_details_quantity(): void
    {
        // $this->withoutExceptionHandling();

        $attribute = 'quantity';

        Passport::actingAs($this->admin, [], 'api');

        $this->order_detail->{$attribute} = 99;

        $data = $this->jsonApiData([$attribute], $this->order_detail);

        $this->jsonApi()
            ->withData($data)
            ->patch($this->route)
            // ->dump()
            ->assertStatus(200);

        $this->assertDatabaseHas('order_details', [
            'id' => $this->order_detail->id,
            $attribute => $this->order_detail->{$attribute},
        ]);
    }

    #[Test]
    public function admin_user_can_not_update_order_details_order(): void
    {
        // $this->withoutExceptionHandling();

        Passport::actingAs($this->admin, [], 'api');

        $order = Order::factory()
            ->for($this->user)
            ->create();

        $related = [
            'order' => $order->id,
        ];

        $data = $this->jsonApiDataWithRelationships($related, ['quantity'], $this->order_detail);

        $this->jsonApi()
            ->withData($data)
            ->patch($this->route)
            // ->dump()
            ->assertStatus(200);

        $this->assertDatabaseMissing('order_details', [
            'id' => $this->order_detail->id,
            'order_id' => $order->id,
        ]);
    }

    #[Test]
    public function admin_user_can_not_update_order_details_product(): void
    {
        // $this->withoutExceptionHandling();

        Passport::actingAs($this->admin, [], 'api');

        $product = Product::factory()
            ->hasPlus()
            ->create();

        $related = [
            'product' => $product->id,
        ];

        $data = $this->jsonApiDataWithRelationships($related, ['quantity'], $this->order_detail);

        $this->jsonApi()
            ->withData($data)
            ->patch($this->route)
            // ->dump()
            ->assertStatus(200);

        $this->assertDatabaseMissing('order_details', [
            'id' => $this->order_detail->id,
            'product_id' => $product->id,
        ]);
    }

    #[Test]
    public function admin_user_can_not_update_order_details_plus(): void
    {
        // $this->withoutExceptionHandling();

        Passport::actingAs($this->admin, [], 'api');

        $product = Product::factory()
            ->hasPlus()
            ->create();

        $related = [
            'plus' => $product->plus->map(function ($v) {
                return $v->id;
            })
        ];

        $data = $this->jsonApiDataWithRelationships($related, ['quantity'], $this->order_detail);

        $this->jsonApi()
            ->withData($data)
            ->patch($this->route)
            // ->dump()
            ->assertStatus(200);


        $this->assertDatabaseMissing('model_has_plus', [
            'model_type' => OrderDetail::class,
            'model_id' => $this->order_detail->id,
            'plu_id' => $product->plus->first()->id,
        ]);
    }

    #[Test]
    public function auth_user_can_not_update_any_order_details(): void
    {
        // $this->withoutExceptionHandling();

        Passport::actingAs($this->user, [], 'api');

        $this->order_detail->quantity = 99;

        $data = $this->jsonApiData(['quantity'], $this->order_detail);

        $this->jsonApi()
            ->withData($data)
            ->patch($this->route)
            // ->dump()
            ->assertStatus(403);
    }

    #[Test]
    public function guest_user_can_not_update_any_order_details(): void
    {
        // $this->withoutExceptionHandling();

        $this->order_detail->quantity = 99;

        $data = $this->jsonApiData(['quantity'], $this->order_detail);

        $this->jsonApi()
            ->withData($data)
            ->patch($this->route)
            // ->dump()
            ->assertStatus(401);
    }
}
