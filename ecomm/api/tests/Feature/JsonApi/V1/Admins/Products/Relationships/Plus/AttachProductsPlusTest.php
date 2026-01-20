<?php

namespace Tests\Feature\JsonApi\V1\Admins\Products\Relationships\Plus;

use App\Models\Plu;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Collection;
use Laravel\Passport\Passport;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class AttachProductsPlusTest extends TestCase
{
    use RefreshDatabase;

    private Product $product;

    private Collection $plus;

    private string $route;

    private array $structure;

    private array $data;

    public function setUp(): void
    {
        parent::setUp();

        $this->plus = Plu::factory()
            ->count(2)
            ->create();

        $this->product = Product::factory()
            ->hasAttached($this->plus->first())
            ->create();

        $this->data =  [
            [
                'type' => 'plus',
                'id' => $this->plus->last()->id,
            ]
        ];

        $this->route = route(
            'v1.admins.products.plus.attach',
            $this->product
        );
    }

    #[Test]
    public function admin_user_can_attach_products_plus_relationships(): void
    {
        // $this->withoutExceptionHandling();

        Passport::actingAs($this->admin, [], 'api');

        $response = $this->jsonApi()
            ->withData($this->data)
            ->post($this->route)
            // ->dump()
            ->assertStatus(204);

        $this->assertDatabaseHas('model_has_plus', [
            'model_type' => Product::class,
            'model_id' => $this->product->id,
            'plu_id' => $this->plus->first()->id,
        ]);

        $this->assertDatabaseHas('model_has_plus', [
            'model_type' => Product::class,
            'model_id' => $this->product->id,
            'plu_id' => $this->plus->last()->id,
        ]);
    }

    #[Test]
    public function auth_user_can_not_attach_products_plus_relationships(): void
    {
        // $this->withoutExceptionHandling();

        $user = User::factory()->create();

        Passport::actingAs($user, [], 'api');

        $response = $this->jsonApi()
            ->withData($this->data)
            ->post($this->route)
            // ->dump()
            ->assertStatus(403);
    }

    #[Test]
    public function guest_user_can_not_attach_products_plus_relationships(): void
    {
        // $this->withoutExceptionHandling();

        $response = $this->jsonApi()
            ->withData($this->data)
            ->post($this->route)
            // ->dump()
            ->assertStatus(401);
    }
}
