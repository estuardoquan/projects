<?php

namespace Tests\Feature\JsonApi\V1\Admins\Categories;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Passport\Passport;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class StoreCategoriesTest extends TestCase
{
    use RefreshDatabase;

    private string $route;

    private array $attributes;

    public function setUp(): void
    {
        parent::setUp();

        $this->attributes = [
            'active',
            'name',
            'description',
            'slug',
        ];

        $this->route = route('v1.admins.categories.store');
    }

    #[Test]
    public function admin_user_can_store_categories(): void
    {
        // $this->withExceptionHandling();

        $category = Category::factory()
            ->make();

        $product = Product::factory()
            ->create();

        $related = [
            'products' => [
                $product->id
            ]
        ];

        $data = $this->jsonApiDataWithRelationships($related, $this->attributes, $category, 'categories');

        Passport::actingAs($this->admin, [], 'api');

        $response = $this->jsonApi()
            ->withData($data)
            ->post($this->route)
            // ->dump()
            ->assertStatus(201);

        $response->assertJsonStructure(static::jsonApiStructureRelated());

        $id = $response->json('data.id');

        $this->assertDatabaseHas('categories', [
            'id' => $id,
        ]);

        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'category_id' => $id,
        ]);
    }

    #[Test]
    public function categories_active_is_required(): void
    {
        // $this->withExceptionHandling();

        $category = Category::factory()
            ->make([
                'active' => null,
            ]);

        $data = $this->jsonApiData($this->attributes, $category);

        Passport::actingAs($this->admin, [], 'api');

        $response = $this->jsonApi()
            ->withData($data)
            ->post($this->route)
            // ->dump()
            ->assertStatus(422);
    }

    #[Test]
    public function categories_active_is_json_api_boolean(): void
    {
        // $this->withExceptionHandling();

        $category = Category::factory()
            ->make();

        $data = $this->jsonApiData($this->attributes, $category);

        $data['attributes']['active'] = '1';

        Passport::actingAs($this->admin, [], 'api');

        $response = $this->jsonApi()
            ->withData($data)
            ->post($this->route)
            // ->dump()
            ->assertStatus(422);
    }

    #[Test]
    public function categories_name_is_required(): void
    {
        // $this->withExceptionHandling();

        $category = Category::factory()
            ->make([
                'name' => null
            ]);

        $data = $this->jsonApiData($this->attributes, $category);

        Passport::actingAs($this->admin, [], 'api');

        $response = $this->jsonApi()
            ->withData($data)
            ->post($this->route)
            // ->dump()
            ->assertStatus(422);
    }

    #[Test]
    public function categories_description_is_nullable_if_not_present(): void
    {
        // $this->withExceptionHandling();

        $category = Category::factory()
            ->make();


        $data = $this->jsonApiData($this->attributes, $category);

        unset($data['attributes']['description']);

        Passport::actingAs($this->admin, [], 'api');

        $response = $this->jsonApi()
            ->withData($data)
            ->post($this->route)
            // ->dump()
            ->assertStatus(201);

        $response->assertJsonStructure(static::jsonApiStructureRelated());
    }

    #[Test]
    public function categories_description_is_string_if_present(): void
    {
        // $this->withExceptionHandling();

        $category = Category::factory()
            ->make([
                'description' => null
            ]);


        $data = $this->jsonApiData($this->attributes, $category);

        Passport::actingAs($this->admin, [], 'api');

        $response = $this->jsonApi()
            ->withData($data)
            ->post($this->route)
            // ->dump()
            ->assertStatus(422);
    }

    #[Test]
    public function categories_slug_is_required(): void
    {
        // $this->withExceptionHandling();

        $category = Category::factory()
            ->make([
                'slug' => null
            ]);

        $data = $this->jsonApiData($this->attributes, $category);

        Passport::actingAs($this->admin, [], 'api');

        $response = $this->jsonApi()
            ->withData($data)
            ->post($this->route)
            // ->dump()
            ->assertStatus(422);
    }

    #[Test]
    public function categories_slug_is_unique(): void
    {
        // $this->withExceptionHandling();
        Category::factory()->create([
            'slug' => 'unique-slug',
        ]);

        $category = Category::factory()
            ->make([
                'slug' => 'unique-slug',
            ]);

        $data = $this->jsonApiData($this->attributes, $category);

        Passport::actingAs($this->admin, [], 'api');

        $response = $this->jsonApi()
            ->withData($data)
            ->post($this->route)
            // ->dump()
            ->assertStatus(422);
    }

    #[Test]
    public function auth_user_can_not_store_categories(): void
    {
        // $this->withExceptionHandling();

        $category = Category::factory()
            ->make();

        $data = $this->jsonApiData($this->attributes, $category);

        $user = User::factory()->create();

        Passport::actingAs($user, [], 'api');

        $response = $this->jsonApi()
            ->withData($data)
            ->post($this->route)
            // ->dump()
            ->assertStatus(403);
    }

    #[Test]
    public function guest_user_can_not_store_categories(): void
    {
        // $this->withExceptionHandling();

        $category = Category::factory()
            ->make();

        $data = $this->jsonApiData($this->attributes, $category);

        $response = $this->jsonApi()
            ->withData($data)
            ->post($this->route)
            // ->dump()
            ->assertStatus(401);
    }
}
