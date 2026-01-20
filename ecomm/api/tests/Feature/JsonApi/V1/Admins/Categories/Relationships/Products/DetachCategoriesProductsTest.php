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

class DetachCategoriesProductsTest extends TestCase
{
    use RefreshDatabase;

    private Category $category;

    private Collection $products;

    private Collection $old_products;

    private string $route;

    private array $structure;

    private array $data;

    public function setUp(): void
    {
        parent::setUp();

        $this->category = Category::factory()
            ->create();

        $this->products = Product::factory()
            ->for($this->category)
            ->count(2)
            ->create();

        $this->data = $this->products->map(function (Product $p) {
            return [
                'type' => 'products',
                'id' => $p->id,
            ];
        })->toArray();

        $this->route = route('v1.admins.categories.products.detach', $this->category);
    }

    #[Test]
    public function admin_user_can_detach_categories_products_relationships(): void
    {
        // $this->withoutExceptionHandling();

        Passport::actingAs($this->admin, [], 'api');

        $response = $this->jsonApi()
            ->withData($this->data)
            ->delete($this->route)
            // ->dump()
            ->assertStatus(204);

        $this->assertDatabaseMissing('products', [
            'id' => $this->products->first()->id,
            'department_id' => $this->category->id,
        ]);

        $this->assertDatabaseMissing('products', [
            'id' => $this->products->last()->id,
            'department_id' => $this->category->id,
        ]);
    }

    #[Test]
    public function auth_user_can_not_dettach_categories_products_relationships(): void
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
    public function guest_user_can_not_dettach_categories_products_relationships(): void
    {
        // $this->withoutExceptionHandling();

        $response = $this->jsonApi()
            ->withData($this->data)
            ->delete($this->route)
            // ->dump()
            ->assertStatus(401);
    }
}
