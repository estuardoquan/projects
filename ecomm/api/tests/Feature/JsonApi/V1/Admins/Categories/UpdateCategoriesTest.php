<?php

namespace Tests\Feature\JsonApi\V1\Admins\Categories;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Passport\Passport;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class UpdateCategoriesTest extends TestCase
{
    use RefreshDatabase;

    private string $route;

    private array $attributes;

    private Category $category;

    public function setUp(): void
    {
        parent::setUp();

        $this->attributes = [
            'active',
            'name',
            'description',
            'slug',
        ];

        $this->category = Category::factory()->create();


        $this->route = route('v1.admins.categories.update', $this->category);
    }

    #[Test]
    public function admin_user_can_update_categories_active(): void
    {
        // $this->withExceptionHandling();

        $attribute = 'active';

        $this->category->{$attribute} = false;

        $data = $this->jsonApiData([$attribute], $this->category, 'categories');

        Passport::actingAs($this->admin, [], 'api');

        $response = $this->jsonApi()
            ->withData($data)
            ->patch($this->route)
            // ->dump()
            ->assertStatus(200);

        $response->assertJsonStructure(static::jsonApiStructureRelated());

        $this->assertDatabaseHas('categories', [
            'id' => $this->category->id,
            $attribute => $this->category->{$attribute},
        ]);
    }

    #[Test]
    public function admin_user_can_update_categories_name(): void
    {
        // $this->withExceptionHandling();

        $attribute = 'name';

        $this->category->{$attribute} = 'string';

        $data = $this->jsonApiData([$attribute], $this->category, 'categories');

        Passport::actingAs($this->admin, [], 'api');

        $response = $this->jsonApi()
            ->withData($data)
            ->patch($this->route)
            // ->dump()
            ->assertStatus(200);

        $response->assertJsonStructure(static::jsonApiStructureRelated());

        $this->assertDatabaseHas('categories', [
            'id' => $this->category->id,
            $attribute => $this->category->{$attribute},
        ]);
    }

    #[Test]
    public function admin_user_can_update_categories_description(): void
    {
        // $this->withExceptionHandling();

        $attribute = 'description';

        $this->category->{$attribute} = 'string';

        $data = $this->jsonApiData([$attribute], $this->category, 'categories');

        Passport::actingAs($this->admin, [], 'api');

        $response = $this->jsonApi()
            ->withData($data)
            ->patch($this->route)
            // ->dump()
            ->assertStatus(200);

        $response->assertJsonStructure(static::jsonApiStructureRelated());

        $this->assertDatabaseHas('categories', [
            'id' => $this->category->id,
            $attribute => $this->category->{$attribute},
        ]);
    }

    #[Test]
    public function admin_user_can_update_categories_slug(): void
    {
        // $this->withExceptionHandling();

        $attribute = 'slug';

        $this->category->{$attribute} = 'unique-slug';

        $data = $this->jsonApiData([$attribute], $this->category, 'categories');

        Passport::actingAs($this->admin, [], 'api');

        $response = $this->jsonApi()
            ->withData($data)
            ->patch($this->route)
            // ->dump()
            ->assertStatus(200);

        $response->assertJsonStructure(static::jsonApiStructureRelated());

        $this->assertDatabaseHas('categories', [
            'id' => $this->category->id,
            $attribute => $this->category->{$attribute},
        ]);
    }


    #[Test]
    public function admin_user_can_not_update_categories_products(): void
    {
        // $this->withExceptionHandling();

        $product = Product::factory()->create();

        $related = [
            'products' => [$product->id],
        ];

        $data = $this->jsonApiDataWithRelationships($related, $this->attributes, $this->category, 'categories');

        Passport::actingAs($this->admin, [], 'api');

        $response = $this->jsonApi()
            ->withData($data)
            ->patch($this->route)
            // ->dump()
            ->assertStatus(200);

        $response->assertJsonStructure(static::jsonApiStructureRelated());

        $this->assertDatabaseMissing('products', [
            'id' => $product->id,
            'department_id' => $this->category->id,
        ]);
    }

    #[Test]
    public function auth_user_can_not_update_categories(): void
    {
        // $this->withExceptionHandling();

        $this->category->name = 'string';

        $user = User::factory()->create();

        $data = $this->jsonApiData($this->attributes, $this->category, 'categories');

        Passport::actingAs($user, [], 'api');

        $response = $this->jsonApi()
            ->withData($data)
            ->patch($this->route)
            // ->dump()
            ->assertStatus(403);
    }

    #[Test]
    public function guest_user_can_not_update_categories(): void
    {
        // $this->withExceptionHandling();

        $this->category->name = 'string';

        $data = $this->jsonApiData($this->attributes, $this->category, 'categories');

        $response = $this->jsonApi()
            ->withData($data)
            ->patch($this->route)
            // ->dump()
            ->assertStatus(401);
    }
}
