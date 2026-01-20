<?php

namespace Tests\Feature\JsonApi\V1\Shop\Products\Relationships\Variants\Includes;

use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Passport\Passport;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class IncludeShopProductsVariantsIndexTest extends TestCase
{
    use RefreshDatabase;

    private Product $product;

    private string $route;

    public function setUp(): void
    {
        parent::setUp();

        $this->product = Product::factory()
            ->active()
            ->hasProductVariants()
            ->create();

        $this->route = route('v1.shop.products.index');
    }

    #[Test]
    public function auth_user_can_include_variants_in_shop_products_index(): void
    {
        $this->withoutExceptionHandling();

        $user = User::factory()->create();

        Passport::actingAs($user, [], 'api');

        $response = $this->jsonApi()
            ->IncludePaths('variants')
            ->get($this->route)
            // ->dump()
            ->assertStatus(200);

        $response->assertJsonStructure(static::jsonApiStructureIndexIncluded());
    }

    #[Test]
    public function guest_user_can_include_variants_in_shop_products_index(): void
    {
        // $this->withoutExceptionHandling();

        $response = $this->jsonApi()
            ->IncludePaths('variants')
            ->get($this->route)
            // ->dump()
            ->assertStatus(200);

        $response->assertJsonStructure(static::jsonApiStructureIndexIncluded());
    }
}
