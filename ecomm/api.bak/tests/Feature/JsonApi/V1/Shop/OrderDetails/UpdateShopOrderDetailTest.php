<?php

namespace Tests\Feature\JsonApi\V1\Shop\OrderDetails;

use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\Plu;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Passport\Passport;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class UpdateShopOrderDetailTest extends TestCase
{
    use RefreshDatabase;

    private OrderDetail $order_detail;

    private User $user;

    private string $route;

    public function setUp(): void
    {
        parent::setUp();

        $this->order_detail = OrderDetail::factory()
            ->for(Order::factory()->forUser())
            ->for(Product::factory()->active())
            ->hasPlus()
            ->create();

        $this->user = $this->order_detail->order->user;

        $this->route = route(
            'v1.shop.order-details.update',
            $this->order_detail
        );
    }

    #[Test]
    public function auth_user_can_update_shop_order_details(): void
    {
        // $this->withoutExceptionHandling();

        Passport::actingAs($this->user, [], 'api');

        $this->order_detail->quantity = 99;

        $data = $this->jsonApiData(['quantity'], $this->order_detail);

        $this->jsonApi()
            ->withData($data)
            ->patch($this->route)
            // ->dump()
            ->assertStatus(200);


        $this->assertDatabaseHas('order_details', [
            'id' => $this->order_detail->id,
            'order_id' => $this->order_detail->order->id,
            'product_id' => $this->order_detail->product->id,
            'quantity' => $this->order_detail->quantity,
        ]);
    }

    #[Test]
    public function auth_user_can_not_update_shop_order_details_order(): void
    {
        // $this->withoutExceptionHandling();

        Passport::actingAs($this->user, [], 'api');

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
            'product_id' => $this->order_detail->product->id,
            'quantity' => $this->order_detail->quantity,
        ]);
    }

    #[Test]
    public function auth_user_can_not_update_shop_order_details_product(): void
    {
        // $this->withoutExceptionHandling();

        Passport::actingAs($this->user, [], 'api');

        $product = Product::factory()
            ->active()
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
            'order_id' => $this->order_detail->order->id,
            'product_id' => $product->id,
            'quantity' => $this->order_detail->quantity,
        ]);
    }

    #[Test]
    public function auth_user_can_not_update_shop_order_details_plus(): void
    {
        // $this->withoutExceptionHandling();

        Passport::actingAs($this->user, [], 'api');

        $product = Product::factory()
            ->active()
            ->has(
                Plu::factory()
                    ->stock()
            )
            ->create();

        $related = [
            'plus' => $product->plus->map(function ($v) {
                return $v->id;
            })
        ];

        $data = $this->jsonApiDataWithRelationships(
            $related,
            ['quantity'],
            $this->order_detail
        );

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
    public function auth_user_can_not_update_another_users_shop_order_details(): void
    {
        // $this->withoutExceptionHandling();

        Passport::actingAs(User::factory()->create(), [], 'api');

        $this->order_detail->quantity = 99;

        $data = $this->jsonApiData(['quantity'], $this->order_detail);

        $this->jsonApi()
            ->withData($data)
            ->patch($this->route)
            // ->dump()
            ->assertStatus(404);
    }

    #[Test]
    public function guest_user_can_not_update_any_shop_order_details(): void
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
