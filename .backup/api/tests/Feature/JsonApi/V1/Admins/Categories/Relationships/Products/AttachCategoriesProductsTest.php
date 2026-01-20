<?php

namespace Tests\Feature\JsonApi\V1\Admins\Categories\Relationships\Products;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Collection;
use Laravel\Passport\Passport;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class AttachCategoriesProductsTest extends TestCase
{
    use RefreshDatabase;

    private Category $category;

    private Collection $products;

    private string $route;

    private array $structure;

    private array $data;

    public function setUp(): void
    {
        parent::setUp();

        $this->products = Product::factory()
            ->count(2)
            ->create();

        $this->data = $this->products->map(function (Product $p) {
            return [
                'type' => 'products',
                'id' => $p->id,
            ];
        })->toArray();

        $this->category = Category::factory()
            ->create();

        $this->route = route('v1.admins.categories.products.attach', $this->category);
    }

    #[Test]
    public function admin_user_can_attach_categories_products_relationships(): void
    {
        // $this->withoutExceptionHandling();

        Passport::actingAs($this->admin, [], 'api');

        $response = $this->jsonApi()
            ->withData($this->data)
            ->post($this->route)
            // ->dump()
            ->assertStatus(204);

        $this->assertDatabaseHas('products', [
            'id' => $this->products->first()->id,
            'category_id' => $this->category->id,
        ]);

        $this->assertDatabaseHas('products', [
            'id' => $this->products->last()->id,
            'category_id' => $this->category->id,
        ]);
    }

    #[Test]
    public function auth_user_can_not_attach_categories_products_relationships(): void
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
    public function guest_user_can_attach_categories_products_relationships(): void
    {
        // $this->withoutExceptionHandling();

        $response = $this->jsonApi()
            ->withData($this->data)
            ->post($this->route)
            // ->dump()
            ->assertStatus(401);
    }
}
