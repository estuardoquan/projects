<?php

namespace Tests\Feature\JsonApi\V1\Admins\Plus\Relationships\OrderDetails;

use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\Plu;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Passport\Passport;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class IndexPlusOrderDetailsTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    private Plu $plu;

    private string $route;

    private array $structure;

    public function setUp(): void
    {
        parent::setUp();

        $this->user = User::factory()->create();

        $detail = OrderDetail::factory()
            ->for(Order::factory()->for($this->user))
            ->forProduct()
            ->create();

        $this->plu = Plu::factory()
            ->hasAttached($detail)
            ->hasAttached($detail->product)
            ->create();

        $this->route = route('v1.admins.plus.order-details', $this->plu);
    }

    #[Test]
    public function admin_user_can_index_plus_order_details(): void
    {
        // $this->withoutExceptionHandling();

        Passport::actingAs($this->admin, [], 'api');

        $response = $this->jsonApi()
            ->get($this->route)
            // ->dump()
            ->assertStatus(200);

        $response->assertJsonStructure(
            static::jsonApiStructureIndexRelated()
        );
    }
    #[Test]
    public function auth_user_can_not_index_plus_order_details(): void
    {
        // $this->withoutExceptionHandling();

        Passport::actingAs($this->user, [], 'api');

        $response = $this->jsonApi()
            ->get($this->route)
            // ->dump()
            ->assertStatus(403);
    }

    #[Test]
    public function guest_user_can_not_index_plus_order_details(): void
    {
        // $this->withoutExceptionHandling();

        $response = $this->jsonApi()
            ->get($this->route)
            // ->dump()
            ->assertStatus(401);
    }
}
