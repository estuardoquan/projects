<?php

namespace Tests\Feature\JsonApi\V1\Admins\Products;

use App\Models\Category;
use App\Models\Plu;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Passport\Passport;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class UpdateProductTest extends TestCase
{
    use RefreshDatabase;

    private string $route;

    private array $attributes;

    private Product $product;

    public function setUp(): void
    {
        parent::setUp();

        $this->attributes = [
            'active',
            'name',
            'description',
            'slug',
        ];

        $this->product = Product::factory()->create();


        $this->route = route('v1.admins.products.update', $this->product);
    }

    #[Test]
    public function admin_user_can_update_products_active(): void
    {
        // $this->withExceptionHandling();

        $attribute = 'active';

        $this->product->{$attribute} = true;

        $data = $this->jsonApiData([$attribute], $this->product);

        Passport::actingAs($this->admin, [], 'api');

        $response = $this->jsonApi()
            ->withData($data)
            ->patch($this->route)
            // ->dump()
            ->assertStatus(200);

        $response->assertJsonStructure(static::jsonApiStructureRelated());

        $this->assertDatabaseHas('products', [
            'id' => $this->product->id,
            $attribute => $this->product->{$attribute},
        ]);
    }

    #[Test]
    public function admin_user_can_update_products_description(): void
    {
        // $this->withExceptionHandling();

        $attribute = 'description';

        $this->product->{$attribute} = 'string';

        $data = $this->jsonApiData([$attribute], $this->product);

        Passport::actingAs($this->admin, [], 'api');

        $response = $this->jsonApi()
            ->withData($data)
            ->patch($this->route)
            // ->dump()
            ->assertStatus(200);

        $response->assertJsonStructure(static::jsonApiStructureRelated());

        $this->assertDatabaseHas('products', [
            'id' => $this->product->id,
            $attribute => $this->product->{$attribute},
        ]);
    }

    #[Test]
    public function admin_user_can_update_products_multiplier(): void
    {
        // $this->withExceptionHandling();

        $attribute = 'multiplier';

        $this->product->{$attribute} = 4;

        $data = $this->jsonApiData([$attribute], $this->product);

        Passport::actingAs($this->admin, [], 'api');

        $response = $this->jsonApi()
            ->withData($data)
            ->patch($this->route)
            // ->dump()
            ->assertStatus(200);

        $response->assertJsonStructure(static::jsonApiStructureRelated());

        $this->assertDatabaseHas('products', [
            'id' => $this->product->id,
            $attribute => $this->product->{$attribute},
        ]);
    }

    #[Test]
    public function admin_user_can_update_products_name(): void
    {
        // $this->withExceptionHandling();

        $attribute = 'name';

        $this->product->{$attribute} = 'string';

        $data = $this->jsonApiData([$attribute], $this->product);

        Passport::actingAs($this->admin, [], 'api');

        $response = $this->jsonApi()
            ->withData($data)
            ->patch($this->route)
            // ->dump()
            ->assertStatus(200);

        $response->assertJsonStructure(static::jsonApiStructureRelated());

        $this->assertDatabaseHas('products', [
            'id' => $this->product->id,
            $attribute => $this->product->{$attribute},
        ]);
    }

    #[Test]
    public function admin_user_can_update_products_slug(): void
    {
        // $this->withExceptionHandling();

        $attribute = 'slug';

        $this->product->{$attribute} = 'unique-slug';

        $data = $this->jsonApiData([$attribute], $this->product);

        Passport::actingAs($this->admin, [], 'api');

        $response = $this->jsonApi()
            ->withData($data)
            ->patch($this->route)
            // ->dump()
            ->assertStatus(200);

        $response->assertJsonStructure(static::jsonApiStructureRelated());

        $this->assertDatabaseHas('products', [
            'id' => $this->product->id,
            $attribute => $this->product->{$attribute},
        ]);
    }

    #[Test]
    public function admin_user_can_not_update_products_category_relationship(): void
    {
        // $this->withExceptionHandling();
        $category = Category::factory()->create();

        $related = [
            'category' => $category->id
        ];

        $data = $this->jsonApiDataWithRelationships(
            $related,
            [],
            $this->product
        );

        Passport::actingAs($this->admin, [], 'api');

        $response = $this->jsonApi()
            ->withData($data)
            ->patch($this->route)
            // ->dump()
            ->assertStatus(200);

        $response->assertJsonStructure(static::jsonApiStructureRelated());

        $this->assertDatabaseHas('products', [
            'id' => $this->product->id,
            'category_id' => null,
        ]);
    }

    #[Test]
    public function admin_user_can_not_update_products_plus_relationship(): void
    {
        // $this->withExceptionHandling();
        $plu = Plu::factory()->create();

        $related = [
            'plus' => [$plu->id]
        ];

        $data = $this->jsonApiDataWithRelationships(
            $related,
            [],
            $this->product
        );

        Passport::actingAs($this->admin, [], 'api');

        $response = $this->jsonApi()
            ->withData($data)
            ->patch($this->route)
            // ->dump()
            ->assertStatus(200);

        $response->assertJsonStructure(static::jsonApiStructureRelated());

        $this->assertDatabaseMissing('model_has_plus', [
            'model_type' => Product::class,
            'model_id' => $this->product->id,
            'plu_id' => $plu->id,
        ]);
    }

    #[Test]
    public function auth_user_can_not_update_products(): void
    {
        // $this->withExceptionHandling();

        $this->product->name = 'string';

        $user = User::factory()->create();

        $data = $this->jsonApiData($this->attributes, $this->product);

        Passport::actingAs($user, [], 'api');

        $response = $this->jsonApi()
            ->withData($data)
            ->patch($this->route)
            // ->dump()
            ->assertStatus(403);
    }

    #[Test]
    public function guest_user_can_not_update_products(): void
    {
        // $this->withExceptionHandling();

        $this->product->name = 'string';

        $user = User::factory()->create();

        $data = $this->jsonApiData($this->attributes, $this->product);

        $response = $this->jsonApi()
            ->withData($data)
            ->patch($this->route)
            // ->dump()
            ->assertStatus(401);
    }
}
