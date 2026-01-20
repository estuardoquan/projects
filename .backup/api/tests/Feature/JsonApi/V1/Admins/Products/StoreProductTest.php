<?php

namespace Tests\Feature\JsonApi\V1\Admins\Products;

use App\Models\Category;
use App\Models\Department;
use App\Models\Plu;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Passport\Passport;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class StoreProductTest extends TestCase
{
    use RefreshDatabase;

    private string $route;

    private array $attributes;

    public function setUp(): void
    {
        parent::setUp();

        $this->attributes = [
            'name',
            'slug',
        ];

        $this->route = route('v1.admins.products.store');
    }

    #[Test]
    public function admin_user_can_store_products_min(): void
    {
        // $this->withExceptionHandling();

        $product = Product::factory()
            ->make();

        $data = $this->jsonApiData($this->attributes, $product);

        Passport::actingAs($this->admin, [], 'api');

        $response = $this->jsonApi()
            ->withData($data)
            ->post($this->route)
            // ->dump()
            ->assertStatus(201);

        $response->assertJsonStructure(static::jsonApiStructureRelated());

        $id = $response->json('data.id');

        $this->assertDatabaseHas('products', [
            'id' => $id,
            'active' => false,
            'description' => null,
            'multiplier' => 1,
            'category_id' => null,
        ]);
    }

    #[Test]
    public function admin_user_can_store_products_with_description_attribute(): void
    {
        // $this->withExceptionHandling();

        $attribute = 'description';

        $product = Product::factory()
            ->make([
                $attribute => $value = 'string',
            ]);

        array_push($this->attributes, $attribute);

        $data = $this->jsonApiData($this->attributes, $product);

        Passport::actingAs($this->admin, [], 'api');

        $response = $this->jsonApi()
            ->withData($data)
            ->post($this->route)
            // ->dump()
            ->assertStatus(201);

        $response->assertJsonStructure(static::jsonApiStructureRelated());

        $id = $response->json('data.id');

        $this->assertDatabaseHas('products', [
            'id' => $id,
            $attribute => $value,
        ]);
    }


    #[Test]
    public function admin_user_can_store_products_with_multiplier_attribute(): void
    {
        // $this->withExceptionHandling();

        $attribute = 'multiplier';

        $product = Product::factory()
            ->make([
                $attribute => $value = 4,
            ]);

        array_push($this->attributes, $attribute);

        $data = $this->jsonApiData($this->attributes, $product);

        Passport::actingAs($this->admin, [], 'api');

        $response = $this->jsonApi()
            ->withData($data)
            ->post($this->route)
            // ->dump()
            ->assertStatus(201);

        $response->assertJsonStructure(static::jsonApiStructureRelated());

        $id = $response->json('data.id');

        $this->assertDatabaseHas('products', [
            'id' => $id,
            $attribute => $value,
        ]);
    }

    #[Test]
    public function admin_user_can_store_products_with_category_relationship(): void
    {
        // $this->withExceptionHandling();

        $category = Category::factory()
            ->create();

        $related = [
            'category' => $category->id,
        ];

        $product = Product::factory()
            ->make();

        $data = $this->jsonApiDataWithRelationships($related, $this->attributes, $product);

        Passport::actingAs($this->admin, [], 'api');

        $response = $this->jsonApi()
            ->withData($data)
            ->post($this->route)
            // ->dump()
            ->assertStatus(201);

        $response->assertJsonStructure(static::jsonApiStructureRelated());

        $id = $response->json('data.id');

        $this->assertDatabaseHas('products', [
            'id' => $id,
            'category_id' => $category->id,
        ]);
    }

    #[Test]
    public function admin_user_can_store_products_with_plus_relationship(): void
    {
        // $this->withExceptionHandling();

        $plu = Plu::factory()
            ->create();

        $related = [
            'plus' => [
                $plu->id
            ],
        ];

        $product = Product::factory()
            ->make();

        $data = $this->jsonApiDataWithRelationships($related, $this->attributes, $product);

        Passport::actingAs($this->admin, [], 'api');

        $response = $this->jsonApi()
            ->withData($data)
            ->post($this->route)
            // ->dump()
            ->assertStatus(201);

        $response->assertJsonStructure(static::jsonApiStructureRelated());

        $id = $response->json('data.id');

        $this->assertDatabaseHas('products', [
            'id' => $id,
        ]);

        $this->assertDatabaseHas('model_has_plus', [
            'model_type' => Product::class,
            'model_id' => $id,
            'plu_id' => $plu->id,
        ]);
    }

    #[Test]
    public function products_active_is_not_read_on_create(): void
    {
        // $this->withExceptionHandling();

        $product = Product::factory()
            ->make([
                'active' => true
            ]);

        array_push($this->attributes, 'active');

        $data = $this->jsonApiData($this->attributes, $product);

        Passport::actingAs($this->admin, [], 'api');

        $response = $this->jsonApi()
            ->withData($data)
            ->post($this->route)
            // ->dump()
            ->assertStatus(201);

        $response->assertJsonStructure(static::jsonApiStructureRelated());

        $id = $response->json('data.id');

        $this->assertDatabaseHas('products', [
            'id' => $id,
            'active' => false,
        ]);
    }

    #[Test]
    public function products_active_is_json_api_boolean(): void
    {
        // $this->withExceptionHandling();
        $attribute = 'active';

        $product = Product::factory()
            ->make();

        $data = $this->jsonApiData($this->attributes, $product);

        $data['attributes'][$attribute] = '1';

        Passport::actingAs($this->admin, [], 'api');

        $response = $this->jsonApi()
            ->withData($data)
            ->post($this->route)
            // ->dump()
            ->assertStatus(422);
    }

    #[Test]
    public function products_description_is_string(): void
    {
        // $this->withExceptionHandling();

        $attribute = 'description';

        $product = Product::factory()
            ->make([
                $attribute => $value = 1,
            ]);

        array_push($this->attributes, $attribute);

        $data = $this->jsonApiData($this->attributes, $product);

        Passport::actingAs($this->admin, [], 'api');

        $response = $this->jsonApi()
            ->withData($data)
            ->post($this->route)
            // ->dump()
            ->assertStatus(422);
    }

    #[Test]
    public function products_multiplier_is_json_api_number(): void
    {
        // $this->withExceptionHandling();

        $attribute = 'multiplier';

        $product = Product::factory()
            ->make();

        array_push($this->attributes, $attribute);

        $data = $this->jsonApiData($this->attributes, $product);

        $data['attributes'][$attribute] = $value = '4';

        Passport::actingAs($this->admin, [], 'api');

        $response = $this->jsonApi()
            ->withData($data)
            ->post($this->route)
            // ->dump()
            ->assertStatus(422);
    }

    #[Test]
    public function products_multiplier_is_integer(): void
    {
        // $this->withExceptionHandling();

        $attribute = 'multiplier';

        $product = Product::factory()
            ->make();

        array_push($this->attributes, $attribute);

        $data = $this->jsonApiData($this->attributes, $product);

        $data['attributes'][$attribute] = $value = 3.99;

        Passport::actingAs($this->admin, [], 'api');

        $response = $this->jsonApi()
            ->withData($data)
            ->post($this->route)
            // ->dump()
            ->assertStatus(422);
    }

    #[Test]
    public function products_multiplier_is_positive(): void
    {
        // $this->withExceptionHandling();

        $attribute = 'multiplier';

        $product = Product::factory()
            ->make([
                $attribute => $value = -3,
            ]);

        array_push($this->attributes, $attribute);

        $data = $this->jsonApiData($this->attributes, $product);

        Passport::actingAs($this->admin, [], 'api');

        $response = $this->jsonApi()
            ->withData($data)
            ->post($this->route)
            // ->dump()
            ->assertStatus(422);
    }

    #[Test]
    public function products_name_is_required(): void
    {
        // $this->withExceptionHandling();

        $product = Product::factory()
            ->make([
                'name' => null
            ]);

        $data = $this->jsonApiData($this->attributes, $product);

        Passport::actingAs($this->admin, [], 'api');

        $response = $this->jsonApi()
            ->withData($data)
            ->post($this->route)
            // ->dump()
            ->assertStatus(422);
    }

    #[Test]
    public function products_slug_is_required(): void
    {
        // $this->withExceptionHandling();

        $product = Product::factory()
            ->make([
                'slug' => null
            ]);

        $data = $this->jsonApiData($this->attributes, $product);

        Passport::actingAs($this->admin, [], 'api');

        $response = $this->jsonApi()
            ->withData($data)
            ->post($this->route)
            // ->dump()
            ->assertStatus(422);
    }

    #[Test]
    public function products_slug_is_unique(): void
    {
        // $this->withExceptionHandling();
        Product::factory()->create([
            'slug' => 'unique-slug',
        ]);

        $product = Product::factory()
            ->make([
                'slug' => 'unique-slug',
            ]);

        $data = $this->jsonApiData($this->attributes, $product);

        Passport::actingAs($this->admin, [], 'api');

        $response = $this->jsonApi()
            ->withData($data)
            ->post($this->route)
            // ->dump()
            ->assertStatus(422);
    }


    #[Test]
    public function products_department_relationship_to_one(): void
    {
        // $this->withExceptionHandling();
        $department = Department::factory()->create();

        $related = [
            'department' => [
                $department->id,
            ],
        ];

        $product = Product::factory()
            ->make();

        $data = $this->jsonApiDataWithRelationships($related, $this->attributes, $product);

        Passport::actingAs($this->admin, [], 'api');

        $response = $this->jsonApi()
            ->withData($data)
            ->post($this->route)
            // ->dump()
            ->assertStatus(400);
    }

    #[Test]
    public function products_plus_relationship_to_many(): void
    {
        // $this->withExceptionHandling();
        $plu = Plu::factory()->create();

        $related = [
            'plus' => $plu->id,
        ];

        $product = Product::factory()
            ->make();

        $data = $this->jsonApiDataWithRelationships($related, $this->attributes, $product);

        Passport::actingAs($this->admin, [], 'api');

        $response = $this->jsonApi()
            ->withData($data)
            ->post($this->route)
            // ->dump()
            ->assertStatus(400);
    }

    #[Test]
    public function auth_user_can_not_store_products(): void
    {
        // $this->withExceptionHandling();

        $product = Product::factory()
            ->make();

        $data = $this->jsonApiData($this->attributes, $product);

        $user = User::factory()->create();

        Passport::actingAs($user, [], 'api');

        $response = $this->jsonApi()
            ->withData($data)
            ->post($this->route)
            // ->dump()
            ->assertStatus(403);
    }

    #[Test]
    public function guest_user_can_not_store_products(): void
    {
        // $this->withExceptionHandling();

        $product = Product::factory()
            ->make();

        $data = $this->jsonApiData($this->attributes, $product);

        $response = $this->jsonApi()
            ->withData($data)
            ->post($this->route)
            // ->dump()
            ->assertStatus(401);
    }
}
