<?php

namespace Tests\Feature\JsonApi\V1\Shop\Products\Relationships\Categories;

use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Passport\Passport;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class ShopProductsCategoryRelationshipTest extends TestCase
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
            ->forCategory(['active' => 1])
            ->create();

        $this->route = route('v1.shop.products.category.show', $this->product);
    }

    #[Test]
    public function auth_user_can_read_shop_products_category_relationship(): void
    {
        // $this->withoutExceptionHandling();

        $user = User::factory()->create();

        Passport::actingAs($user, [], 'api');

        $response = $this->jsonApi()
            ->get($this->route)
            // ->dump()
            ->assertStatus(200);
    }

    #[Test]
    public function guest_user_can_read_shop_products_category_relationship(): void
    {
        // $this->withoutExceptionHandling();

        $response = $this->jsonApi()
            ->get($this->route)
            // ->dump()
            ->assertStatus(200);
    }
}
