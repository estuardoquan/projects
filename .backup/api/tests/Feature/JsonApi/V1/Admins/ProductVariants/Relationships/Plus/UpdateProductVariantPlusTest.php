<?php

namespace Tests\Feature\JsonApi\V1\Admins\ProductVariants\Relationships\Plus;

use App\Models\Plu;
use App\Models\ProductVariant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Collection;
use Laravel\Passport\Passport;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class UpdateProductVariantPlusTest extends TestCase
{
    use RefreshDatabase;

    private Collection $plus;

    private ProductVariant $variant;

    private string $route;

    private array $data;

    public function setUp(): void
    {
        parent::setUp();

        $this->plus = Plu::factory()
            ->count(2)
            ->create();

        $this->variant = ProductVariant::factory()
            ->forProduct()
            ->hasAttached($this->plus->first())
            ->create();

        $this->data = [
            [
                'type' => 'plus',
                'id' => $this->plus->last()->id
            ]
        ];

        $this->route = route(
            'v1.admins.product-variants.plus.update',
            $this->variant
        );
    }

    #[Test]
    public function admin_user_can_update_product_variants_plus(): void
    {
        // $this->withoutExceptionHandling();

        Passport::actingAs($this->admin, [], 'api');

        $response = $this->jsonApi()
            ->withData($this->data)
            ->patch($this->route)
            // ->dump()
            ->assertStatus(200);

        $this->assertDatabaseMissing('model_has_plus', [
            'model_type' => ProductVariant::class,
            'model_id' => $this->variant->id,
            'plu_id' => $this->plus->first()->id,
        ]);

        $this->assertDatabaseHas('model_has_plus', [
            'model_type' => ProductVariant::class,
            'model_id' => $this->variant->id,
            'plu_id' => $this->plus->last()->id,
        ]);
    }

    #[Test]
    public function auth_user_can_not_update_product_variants_plus(): void
    {
        // $this->withoutExceptionHandling();

        $user = User::factory()->create();

        Passport::actingAs($user, [], 'api');

        $response = $this->jsonApi()
            ->withData($this->data)
            ->patch($this->route)
            // ->dump()
            ->assertStatus(403);
    }

    #[Test]
    public function guest_user_can_not_update_product_variants_plus(): void
    {
        // $this->withoutExceptionHandling();

        $response = $this->jsonApi()
            ->withData($this->data)
            ->patch($this->route)
            // ->dump()
            ->assertStatus(401);
    }
}
