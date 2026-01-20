<?php

namespace Tests\Feature\JsonApi\V1\Shop\Categories\Relationships\Products;

use App\Models\Category;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Passport\Passport;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class IndexShopCategoriesProductsTest extends TestCase
{
    use RefreshDatabase;

    private Category $category;

    private string $route;

    private array $structure;

    public function setUp(): void
    {
        parent::setUp();

        $this->category = Category::factory()
            ->active()
            ->hasProducts(
                1,
                ['active' => true]
            )->create();

        $this->route = route('v1.shop.categories.products', $this->category);
    }

    #[Test]
    public function auth_user_can_index_shop_active_categories_active_products(): void
    {
        // $this->withoutExceptionHandling();

        $user = User::factory()->create();

        Passport::actingAs($user, [], 'api');

        $response = $this->jsonApi()
            ->get($this->route)
            // ->dump()
            ->assertStatus(200)
            ->assertJsonCount(1, 'data');

        $response->assertJsonStructure(static::jsonApiStructureIndexRelated());
    }

    #[Test]
    public function guest_user_can_index_shop_active_categories_active_products(): void
    {
        // $this->withoutExceptionHandling();

        $response = $this->jsonApi()
            ->get($this->route)
            // ->dump()
            ->assertStatus(200)
            ->assertJsonCount(1, 'data');
    }
}
