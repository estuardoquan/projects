<?php

namespace Tests\Feature\JsonApi\V1\Admins\Products;

use App\Models\Plu;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Passport\Passport;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class DeleteProductTest extends TestCase
{
    use RefreshDatabase;

    private ProductVariant $variant;

    private Product $product;

    private Plu $plu;

    private string $route;

    public function setUp(): void
    {
        parent::setUp();

        $this->product = Product::factory()
            ->create();

        $this->variant = ProductVariant::factory()
            ->for($this->product)
            ->create();

        $this->plu = Plu::factory()
            ->hasAttached($this->product)
            ->hasAttached($this->variant)
            ->create();

        $this->route = route('v1.admins.products.destroy', $this->product);
    }

    #[Test]
    public function admin_user_can_delete_any_products(): void
    {
        // $this->withoutExceptionHandling();

        Passport::actingAs($this->admin, [], 'api');

        $response = $this->jsonApi()
            ->delete($this->route)
            // ->dump()
            ->assertStatus(204);

        $this->assertDatabaseMissing('products', [
            'id' => $this->product->id,
        ]);

        $this->assertDatabaseMissing('product_variants', [
            'id' => $this->variant->id,
        ]);

        $this->assertDatabaseMissing('model_has_plus', [
            'model_type' => Product::class,
            'model_id' => $this->product->id,
            'plu_id' => $this->plu->id,
        ]);

        $this->assertDatabaseMissing('model_has_plus', [
            'model_type' => ProductVariant::class,
            'model_id' => $this->variant->id,
            'plu_id' => $this->plu->id,
        ]);
    }

    #[Test]
    public function auth_user_can_not_delete_any_products(): void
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
    public function guest_user_can_not_delete_any_products(): void
    {
        // $this->withoutExceptionHandling();

        $response = $this->jsonApi()
            ->delete($this->route)
            // ->dump()
            ->assertStatus(401);
    }
}
