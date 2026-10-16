<?php

namespace Tests\Feature\JsonApi\V1\Admins\Products\Relationships\Categories;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Collection;
use Laravel\Passport\Passport;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class UpdateProductsCategoryTest extends TestCase
{
    use RefreshDatabase;

    private Collection $categories;

    private Product $product;

    private array $data;

    private string $route;

    public function setUp(): void
    {
        parent::setUp();

        $this->categories = Category::factory()
            ->count(2)
            ->create();

        $this->product = Product::factory()
            ->for($this->categories->first())
            ->create();

        $this->data = [
            'type' => 'categories',
            'id' => $this->categories->last()->id
        ];

        $this->route = route(
            'v1.admins.products.category.update',
            $this->product
        );
    }

    #[Test]
    public function admin_user_can_update_products_category_relationship(): void
    {
        // $this->withoutExceptionHandling();

        Passport::actingAs($this->admin, [], 'api');

        $response = $this->jsonApi()
            ->withData($this->data)
            ->patch($this->route)
            // ->dump()
            ->assertStatus(200);

        $this->assertDatabaseMissing('products', [
            'id' => $this->product->id,
            'category_id' => $this->categories->first()->id,
        ]);

        $this->assertDatabaseHas('products', [
            'id' => $this->product->id,
            'category_id' => $this->categories->last()->id,
        ]);
    }

    #[Test]
    public function auth_user_can_not_update_products_category_relationships(): void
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
    public function guest_user_can_not_update_products_category_relationships(): void
    {
        // $this->withoutExceptionHandling();

        $response = $this->jsonApi()
            ->withData($this->data)
            ->patch($this->route)
            // ->dump()
            ->assertStatus(401);
    }
}
