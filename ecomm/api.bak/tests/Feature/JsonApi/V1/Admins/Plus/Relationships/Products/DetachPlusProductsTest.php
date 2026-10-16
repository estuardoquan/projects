<?php

namespace Tests\Feature\JsonApi\V1\Admins\Plus\Relationships\Products;

use App\Models\Plu;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Passport\Passport;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class DetachPlusProductsTest extends TestCase
{
    use RefreshDatabase;

    private Plu $plu;

    private Model $model;

    private string $route;

    private array $structure;

    private array $data;

    public function setUp(): void
    {
        parent::setUp();

        $this->model = Product::factory()
            ->create();

        $this->plu = Plu::factory()
            ->hasAttached($this->model)
            ->create();

        $this->data =  [
            [
                'type' => $type = 'products',
                'id' => $this->model->id,
            ]
        ];

        $this->route = route(
            "v1.admins.plus.{$type}.detach",
            $this->plu
        );
    }

    #[Test]
    public function admin_user_can_detach_plus_products_relationships(): void
    {
        // $this->withoutExceptionHandling();

        Passport::actingAs($this->admin, [], 'api');

        $response = $this->jsonApi()
            ->withData($this->data)
            ->delete($this->route)
            // ->dump()
            ->assertStatus(204);

        $this->assertDatabaseMissing('model_has_plus', [
            'model_id' => $this->model->id,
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
