<?php

namespace Tests\Feature\JsonApi\V1\Shop\Products\Relationships\Plus;

use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Passport\Passport;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class ShopProductsPlusTest extends TestCase
{
    use RefreshDatabase;

    private Product $product;

    private string $route;

    private array $structure;

    public function setUp(): void
    {
        parent::setUp();

        $this->product = Product::factory()
            ->active()
            ->hasProductVariants()
            ->hasPlus()
            ->create();


        $variant =  $this->product->productVariants->first();
        $plu = $this->product->plus->first();

        $plu->productVariants()->attach($variant);

        $this->route = route('v1.shop.products.plus', $this->product);
    }

    #[Test]
    public function auth_user_can_index_shop_products_plus(): void
    {
        // $this->withoutExceptionHandling();

        $user = User::factory()->create();

        Passport::actingAs($user, [], 'api');

        $response = $this->jsonApi()
            ->get($this->route)
            // ->dump()
            ->assertStatus(200);

        $response->assertJsonStructure(static::jsonApiStructureIndex());
    }

    #[Test]
    public function guest_user_can_index_shop_products_plus(): void
    {
        // $this->withoutExceptionHandling();

        $response = $this->jsonApi()
            ->get($this->route)
            // ->dump()
            ->assertStatus(200);

        $response->assertJsonStructure(static::jsonApiStructureIndex());
    }
}
