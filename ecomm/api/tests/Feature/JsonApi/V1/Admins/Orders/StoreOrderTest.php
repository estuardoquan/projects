<?php

namespace Tests\Feature\JsonApi\V1\Admins\Orders;

use App\Models\Order;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Passport\Passport;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class StoreOrderTest extends TestCase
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

        $this->route = route('v1.admins.orders.store');
    }


    #[Test]
    public function admin_user_can_store_order(): void
    {
        // $this->withoutExceptionHandling();

        Passport::actingAs($this->admin, [], 'api');

        $data = $this->jsonApiDataWithRelationships(
            $this->data['related'],
            $this->data['attributes'],
            $this->order
        );

        $response = $this->jsonApi()
            ->withData($data)
            ->post($this->route)
            // ->dump()
            ->assertStatus(201);

        $response->assertJsonStructure(static::jsonApiStructure());

        $id = $response->json('data.id');

        $this->assertDatabaseHas('orders', [
            'id' => $id,
            'user_id' => $this->user->id,
        ]);
    }

    #[Test]
    public function admin_user_order_relationship_user_is_required(): void
    {
        // $this->withoutExceptionHandling();

        Passport::actingAs($this->admin, [], 'api');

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
    public function auth_user_can_not_store_order(): void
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
            ->post($this->route)
            // ->dump()
            ->assertStatus(403);
    }

    #[Test]
    public function guest_user_can_not_store_any_order(): void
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
