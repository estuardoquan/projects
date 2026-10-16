<?php

namespace Tests\Feature\JsonApi\V1\Admins\Categories\Relationships\Products;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Sequence;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Collection;
use Laravel\Passport\Passport;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class UpdateCategoriesProductsTest extends TestCase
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
            ->count(2)
            ->state(new Sequence(
                ['category_id' => $this->category->id],
                ['category_id' => null]
            ))->create();

        $this->data =  [
            [
                'type' => 'products',
                'id' => $this->products->last()->id,
            ]
        ];

        $this->route = route(
            'v1.admins.categories.products.update',
            $this->category
        );
    }

    #[Test]
    public function admin_user_can_update_categories_products_relationships(): void
    {
        // $this->withoutExceptionHandling();

        Passport::actingAs($this->admin, [], 'api');

        $response = $this->jsonApi()
            ->withData($this->data)
            ->patch($this->route)
            // ->dump()
            ->assertStatus(200);

        $this->assertDatabaseMissing('products', [
            'id' => $this->products->first()->id,
            'category_id' => $this->category->id,
        ]);

        $this->assertDatabaseHas('products', [
            'id' => $this->products->last()->id,
            'category_id' => $this->category->id,
        ]);
    }

    #[Test]
    public function auth_user_can_not_update_categories_products_relationships(): void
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
    public function guest_user_can_not_update_categories_products_relationships(): void
    {
        // $this->withoutExceptionHandling();

        $response = $this->jsonApi()
            ->withData($this->data)
            ->patch($this->route)
            // ->dump()
            ->assertStatus(401);
    }
}
