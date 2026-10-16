<?php

namespace Tests\Feature\JsonApi\V1\Admins\Products\Relationships\Plus;

use App\Models\Plu;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Laravel\Passport\Passport;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class DetachProductsPlusTest extends TestCase
{
    use RefreshDatabase;

    private Product $product;

    private Plu $plu;

    private string $route;

    private array $structure;

    private array $data;

    public function setUp(): void
    {
        parent::setUp();

        $this->plu = Plu::factory()
            ->create();

        $this->product = Product::factory()
            ->hasAttached($this->plu)
            ->create();

        $this->data =  [
            [
                'type' => 'plus',
                'id' => $this->plu->id,
            ]
        ];

        $this->route = route(
            'v1.admins.products.plus.detach',
            $this->product
        );
    }

    #[Test]
    public function admin_user_can_detach_products_plus_relationships(): void
    {
        // $this->withoutExceptionHandling();

        Passport::actingAs($this->admin, [], 'api');

        $response = $this->jsonApi()
            ->withData($this->data)
            ->delete($this->route)
            // ->dump()
            ->assertStatus(204);

        $this->assertDatabaseMissing('model_has_plus', [
            'model_type' => Product::class,
            'model_id' => $this->product->id,
            'plu_id' => $this->plu->id,
        ]);
    }

    #[Test]
    public function auth_user_can_not_detach_products_plus_relationships(): void
    {
        // $this->withoutExceptionHandling();

        $user = User::factory()->create();

        Passport::actingAs($user, [], 'api');

        $response = $this->jsonApi()
            ->withData($this->data)
            ->delete($this->route)
            // ->dump()
            ->assertStatus(403);
    }

    #[Test]
    public function guest_user_can_not_detach_products_plus_relationships(): void
    {
        // $this->withoutExceptionHandling();

        $response = $this->jsonApi()
            ->withData($this->data)
            ->delete($this->route)
            // ->dump()
            ->assertStatus(401);
    }
}
