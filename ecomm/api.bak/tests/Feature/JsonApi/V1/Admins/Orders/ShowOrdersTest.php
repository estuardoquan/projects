<?php

namespace Tests\Feature\JsonApi\V1\Admins\Orders;

use App\Models\Order;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Passport\Passport;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class ShowOrdersTest extends TestCase
{
    use RefreshDatabase;

    private Order $order;

    private Collection $orders;

    private string $route;

    public function setUp(): void
    {
        parent::setUp();

        $this->order = Order::factory()
            ->forUser()
            ->create();

        $this->route = route('v1.admins.orders.show', $this->order);
    }

    #[Test]
    public function admin_user_can_read_any_order(): void
    {
        // $this->withoutExceptionHandling();

        Passport::actingAs($this->admin, [], 'api');

        $response = $this->jsonApi()
            ->get($this->route)
            // ->dump()
            ->assertStatus(200);

        $response->assertJsonStructure(static::jsonApiStructure());
    }

    #[Test]
    public function auth_user_can_not_read_any_order(): void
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
    public function guest_user_can_not_read_any_order(): void
    {
        // $this->withoutExceptionHandling();

        $response = $this->jsonApi()
            ->get($this->route)
            // ->dump()
            ->assertStatus(401);
    }
}
