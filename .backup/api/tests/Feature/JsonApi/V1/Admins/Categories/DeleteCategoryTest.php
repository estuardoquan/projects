<?php

namespace Tests\Feature\JsonApi\V1\Admins\Categories;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Passport\Passport;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class DeleteCategoryTest extends TestCase
{
    use RefreshDatabase;

    private Category $category;

    private Product $product;

    private string $route;

    public function setUp(): void
    {
        parent::setUp();


        $this->category = Category::factory()
            ->create();

        $this->product = Product::factory()
            ->for($this->category)
            ->create();

        $this->route = route('v1.admins.categories.destroy', $this->category);
    }

    #[Test]
    public function admin_user_can_delete_any_categories(): void
    {
        // $this->withoutExceptionHandling();

        Passport::actingAs($this->admin, [], 'api');

        $response = $this->jsonApi()
            ->delete($this->route)
            // ->dump()
            ->assertStatus(204);

        $this->assertDatabaseMissing('categories', [
            'id' => $this->category->id,
        ]);

        $this->assertDatabaseMissing('products', [
            'category_id' => $this->category->id,
            'id' => $this->product->id,
        ]);

        $this->assertDatabaseHas('products', [
            'category_id' => null,
            'id' => $this->product->id,
        ]);
    }

    #[Test]
    public function auth_user_can_not_delete_any_categories(): void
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
    public function guest_user_can_not_delete_any_categories(): void
    {
        // $this->withoutExceptionHandling();

        $response = $this->jsonApi()
            ->delete($this->route)
            // ->dump()
            ->assertStatus(401);
    }
}
