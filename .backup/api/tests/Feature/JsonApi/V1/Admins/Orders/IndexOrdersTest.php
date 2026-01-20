<?php

namespace Tests\Feature\JsonApi\V1\Admins\Orders;

use App\Models\Order;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Passport\Passport;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class IndexOrdersTest extends TestCase
{
    use RefreshDatabase;

    private Order $order;

    private Collection $orders;

    private string $route;

    public function setUp(): void
    {
        parent::setUp();

        $this->order = Order::factory()
            ->for($user = User::factory()
                ->hasAddresses()
                ->create())
            ->hasAttached($user->addresses->first())
            ->create();

        $this->route = route('v1.admins.orders.index');
    }

    #[Test]
    public function admin_user_can_index_orders(): void
    {
        // $this->withoutExceptionHandling();

        Passport::actingAs($this->admin, [], 'api');

        $response = $this->jsonApi()
            ->get($this->route)
            // ->dump()
            ->assertStatus(200)
            ->assertJsonCount(1, 'data');

        $response->assertJsonStructure(static::jsonApiStructureIndexRelated());
    }

    #[Test]
    public function auth_user_can_not_index_any_orders(): void
    {
        // $this->withoutExceptionHandling();

        $user = $this->order->user;

        Passport::actingAs($user, [], 'api');

        $response = $this->jsonApi()
            ->get($this->route)
            // ->dump()
            ->assertStatus(403);
    }

    #[Test]
    public function guest_user_can_not_index_any_orders(): void
    {
        // $this->withoutExceptionHandling();

        $response = $this->jsonApi()
            ->get($this->route)
            // ->dump()
            ->assertStatus(401);
    }
}
