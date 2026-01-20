<?php

namespace Tests\Feature\JsonApi\V1\Admins\Plus\Relationships\Products;

use App\Models\Plu;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Collection;
use Laravel\Passport\Passport;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class AttachPlusProductsTest extends TestCase
{
    use RefreshDatabase;

    private Plu $plu;

    private Collection $models;

    private string $route;

    private array $structure;

    private array $data;

    public function setUp(): void
    {
        parent::setUp();

        $this->models = Product::factory()
            ->count(2)
            ->create();

        $this->plu = Plu::factory()
            ->hasAttached($this->models->first())
            ->create();

        $this->data =  [
            [
                'type' => $type = 'products',
                'id' => $this->models->last()->id,
            ]
        ];

        $this->route = route(
            "v1.admins.plus.{$type}.attach",
            $this->plu
        );
    }

    #[Test]
    public function admin_user_can_attach_plus_products_relationships(): void
    {
        // $this->withoutExceptionHandling();

        Passport::actingAs($this->admin, [], 'api');

        $response = $this->jsonApi()
            ->withData($this->data)
            ->post($this->route)
            // ->dump()
            ->assertStatus(204);

        $this->assertDatabaseHas('model_has_plus', [
            'model_id' => $this->models->first()->id,
            'plu_id' => $this->plu->id,
        ]);

        $this->assertDatabaseHas('model_has_plus', [
            'model_id' => $this->models->last()->id,
            'plu_id' => $this->plu->id,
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
