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

class StoreOrderDetailsTest extends TestCase
{
    use RefreshDatabase;

    private Order $order;

    private Product $product;

    private User $user;

    private array $data;

    private string $route;

    public function setUp(): void
    {
        parent::setUp();

        $this->user = User::factory()->create();

        $this->order = Order::factory()
            ->for($this->user)
            ->create();

        $this->product = Product::factory()
            ->hasPlus()
            ->create();

        $this->data = [
            'attributes' => ['quantity'],
            'related' => [
                'order' => $this->order->id,
                'product' => $this->product->id,
                'plus' => $this->product->plus->map(function ($v) {
                    return $v->id;
                })
            ],
        ];

        $this->route = route('v1.admins.order-details.store');
    }

    #[Test]
    public function admin_user_can_store_order_details(): void
    {
        // $this->withoutExceptionHandling();

        Passport::actingAs($this->admin, [], 'api');

        $order_detail = OrderDetail::factory()
            ->make();

        $data = $this->jsonApiDataWithRelationships($this->data['related'], $this->data['attributes'], $order_detail);

        $response = $this->jsonApi()
            ->withData($data)
            ->post($this->route)
            // ->dump()
            ->assertStatus(201);

        $response->assertJsonStructure(static::jsonApiStructure());

        $this->assertDatabaseHas('orders', [
            'id' => $this->order->id,
            'user_id' => $this->user->id,
        ]);

        $this->assertDatabaseHas('order_details', [
            'id' => $id = $response->json('data.id'),
            'product_id' => $this->product->id,
            'order_id' => $this->order->id,
        ]);

        $this->assertDatabaseHas('model_has_plus', [
            'model_type' => OrderDetail::class,
            'model_id' => $id,
            'plu_id' => $this->product->plus->first()->id,
        ]);
    }

    #[Test]
    public function admin_user_order_details_require_quantity(): void
    {
        // $this->withoutExceptionHandling();

        $order_detail = OrderDetail::factory()
            ->make([
                'quantity' => null
            ]);

        $data = $this->jsonApiDataWithRelationships($this->data['related'], $this->data['attributes'], $order_detail);

        Passport::actingAs($this->admin, [], 'api');

        $response = $this->jsonApi()
            ->withData($data)
            ->post($this->route)
            // ->dump()
            ->assertStatus(422);
    }

    #[Test]
    public function admin_user_order_details_quantity_is_not_string(): void
    {
        // $this->withoutExceptionHandling();

        $order_detail = OrderDetail::factory()
            ->make([
                'quantity' => 'string'
            ]);

        $data = $this->jsonApiDataWithRelationships($this->data['related'], $this->data['attributes'], $order_detail);

        Passport::actingAs($this->admin, [], 'api');

        $response = $this->jsonApi()
            ->withData($data)
            ->post($this->route)
            // ->dump()
            ->assertStatus(422);
    }

    #[Test]
    public function admin_user_order_details_quantity_is_json_api_number(): void
    {
        // $this->withoutExceptionHandling();

        $order_detail = OrderDetail::factory()
            ->make();

        $data = $this->jsonApiDataWithRelationships(
            $this->data['related'],
            $this->data['attributes'],
            $order_detail
        );

        $data['attributes']['quantity'] = '3';

        Passport::actingAs($this->admin, [], 'api');

        $response = $this->jsonApi()
            ->withData($data)
            ->post($this->route)
            // ->dump()
            ->assertStatus(422);
    }

    #[Test]
    public function admin_user_order_details_quantity_is_integer(): void
    {
        // $this->withoutExceptionHandling();

        $order_detail = OrderDetail::factory()
            ->make();

        $data = $this->jsonApiDataWithRelationships(
            $this->data['related'],
            $this->data['attributes'],
            $order_detail
        );

        $data['attributes']['quantity'] = 3.9;

        Passport::actingAs($this->admin, [], 'api');

        $response = $this->jsonApi()
            ->withData($data)
            ->post($this->route)
            // ->dump()
            ->assertStatus(422);
    }

    #[Test]
    public function admin_user_order_details_quantity_is_positive(): void
    {
        // $this->withoutExceptionHandling();

        $order_detail = OrderDetail::factory()
            ->make([
                'quantity' => -3
            ]);

        $data = $this->jsonApiDataWithRelationships($this->data['related'], $this->data['attributes'], $order_detail);

        Passport::actingAs($this->admin, [], 'api');

        $response = $this->jsonApi()
            ->withData($data)
            ->post($this->route)
            // ->dump()
            ->assertStatus(422);
    }


    #[Test]
    public function admin_user_order_details_relationship_order_is_required(): void
    {
        // $this->withoutExceptionHandling();

        $order_detail = OrderDetail::factory()
            ->make();

        unset($this->data['related']['order']);

        $data = $this->jsonApiDataWithRelationships($this->data['related'], $this->data['attributes'], $order_detail);

        Passport::actingAs($this->admin, [], 'api');

        $response = $this->jsonApi()
            ->withData($data)
            ->post($this->route)
            // ->dump()
            ->assertStatus(422);
    }

    #[Test]
    public function admin_user_order_details_relationship_product_is_required(): void
    {
        // $this->withoutExceptionHandling();

        $order_detail = OrderDetail::factory()
            ->make();

        unset($this->data['related']['product']);

        $data = $this->jsonApiDataWithRelationships($this->data['related'], $this->data['attributes'], $order_detail);

        Passport::actingAs($this->admin, [], 'api');

        $response = $this->jsonApi()
            ->withData($data)
            ->post($this->route)
            // ->dump()
            ->assertStatus(422);
    }

    #[Test]
    public function admin_user_order_details_relationship_plus_is_required(): void
    {
        // $this->withoutExceptionHandling();

        $order_detail = OrderDetail::factory()
            ->make();

        unset($this->data['related']['plus']);

        $data = $this->jsonApiDataWithRelationships($this->data['related'], $this->data['attributes'], $order_detail);

        Passport::actingAs($this->admin, [], 'api');

        $response = $this->jsonApi()
            ->withData($data)
            ->post($this->route)
            // ->dump()
            ->assertStatus(422);
    }

    #[Test]
    public function auth_user_can_not_store_any_order_details(): void
    {
        // $this->withoutExceptionHandling();

        $order_detail = OrderDetail::factory()
            ->make();

        $data = $this->jsonApiDataWithRelationships(
            $this->data['related'],
            $this->data['attributes'],
            $order_detail
        );

        Passport::actingAs($this->user, [], 'api');

        $response = $this->jsonApi()
            ->withData($data)
            ->post($this->route)
            // ->dump()
            ->assertStatus(403);
    }

    #[Test]
    public function guest_user_can_not_store_any_order_details(): void
    {
        // $this->withoutExceptionHandling();

        $order_detail = OrderDetail::factory()
            ->make();

        $data = $this->jsonApiDataWithRelationships(
            $this->data['related'],
            $this->data['attributes'],
            $order_detail
        );

        $response = $this->jsonApi()
            ->withData($data)
            ->post($this->route)
            // ->dump()
            ->assertStatus(401);
    }
}
