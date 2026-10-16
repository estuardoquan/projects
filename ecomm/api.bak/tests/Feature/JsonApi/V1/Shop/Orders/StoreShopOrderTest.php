<?php

namespace Tests\Feature\JsonApi\V1\Shop\Orders;

use App\Models\Order;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Passport\Passport;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class StoreShopOrderTest extends TestCase
{
    use RefreshDatabase;

    private Order $order;

    private User $user;

    private array $data;

    private string $route;

    public function setUp(): void
    {
        parent::setUp();

        $this->user = User::factory()->create();

        $this->order = Order::factory()
            ->make();

        $this->data = [
            'attributes' => [],
            'related' => [
                'user' => $this->user->id,
            ],
        ];

        $this->route = route('v1.shop.orders.store');
    }

    #[Test]
    public function auth_user_can_store_shop_order(): void
    {
        // $this->withoutExceptionHandling();

        Passport::actingAs($this->user, [], 'api');

        $data = $this->jsonApiDataWithRelationships(
            $this->data['related'],
            $this->data['attributes'],
            $this->order
        );

        $response = $this->jsonApi()
            ->withData($data)
            // ->dump()
            ->post($this->route)
            ->assertStatus(201);

        $response->assertJsonStructure(static::jsonApiStructure());

        $id = $response->json('data.id');

        $this->assertDatabaseHas('orders', [
            'id' => $id,
            'user_id' => $this->user->id,
        ]);
    }

    #[Test]
    public function auth_user_shop_order_relationship_user_is_required(): void
    {
        // $this->withoutExceptionHandling();

        Passport::actingAs($this->user, [], 'api');

        // unset($this->data['related']['user']);

        $data = $this->jsonApiData(
            $this->data['attributes'],
            $this->order
        );


        $response = $this->jsonApi()
            ->withData($data)
            ->post($this->route)
            // ->dump()
            ->assertStatus(422);
    }

    #[Test]
    public function auth_user_can_not_store_another_users_shop_order(): void
    {
        // $this->withoutExceptionHandling();

        $user = User::factory()->create();

        Passport::actingAs($user, [], 'api');

        $data = $this->jsonApiDataWithRelationships(
            $this->data['related'],
            $this->data['attributes'],
            $this->order
        );

        $response = $this->jsonApi()
            ->withData($data)
            ->post($this->route)
            // ->dump()
            ->assertStatus(404);
    }

    #[Test]
    public function guest_user_can_not_store_any_shop_order(): void
    {
        // $this->withoutExceptionHandling();

        $data = $this->jsonApiDataWithRelationships(
            $this->data['related'],
            $this->data['attributes'],
            $this->order
        );

        $response = $this->jsonApi()
            ->withData($data)
            ->post($this->route)
            // ->dump()
            ->assertStatus(401);
    }
}
