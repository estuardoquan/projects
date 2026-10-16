<?php

namespace Tests\Feature\JsonApi\V1\Admins\ProductVariants;

use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Laravel\Passport\Passport;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class DeleteProductVariantTest extends TestCase
{
    use RefreshDatabase;

    private ProductVariant $variant;

    private string $route;

    public function setUp(): void
    {
        parent::setUp();

        $this->variant = ProductVariant::factory()
            ->forProduct()
            ->hasPlus()
            ->create();

        $this->route = route(
            'v1.admins.product-variants.destroy',
            $this->variant
        );
    }

    #[Test]
    public function admin_user_can_delete_product_variants(): void
    {
        // $this->withoutExceptionHandling();

        Passport::actingAs($this->admin, [], 'api');

        $response = $this->jsonApi()
            ->delete($this->route)
            // ->dump()
            ->assertStatus(204);

        $this->assertDatabaseMissing('product_variants', [
            'id' => $this->variant->id,
        ]);

        $this->assertDatabaseMissing('model_has_plus', [
            'model_type' => ProductVariant::class,
            'model_id' => $this->variant->id,
        ]);
    }

    #[Test]
    public function auth_user_can_not_delete_product_variants(): void
    {
        // $this->withoutExceptionHandling();

        $user = User::factory()->create();

        Passport::actingAs($user, [], 'api');

        $response = $this->jsonApi()
            ->delete($this->route)
            // ->dump()
            ->assertStatus(403);
    }

    #[Test]
    public function guest_user_can_not_delete_product_variants(): void
    {
        // $this->withoutExceptionHandling();

        $response = $this->jsonApi()
            ->delete($this->route)
            // ->dump()
            ->assertStatus(401);
    }
}
