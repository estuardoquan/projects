<?php

namespace Tests\Feature\JsonApi\V1\Admins\Plus;

use App\Models\Plu;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Passport\Passport;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class StorePluTest extends TestCase
{
    use RefreshDatabase;

    private string $route;

    private array $attributes;

    public function setUp(): void
    {
        parent::setUp();

        $this->attributes = [
            'price',
            'sku',
        ];

        $this->route = route('v1.admins.plus.store');
    }

    #[Test]
    public function admin_user_can_store_plu_min(): void
    {
        // $this->withExceptionHandling();

        $plu = Plu::factory()
            ->make();

        $data = $this->jsonApiData($this->attributes, $plu);

        Passport::actingAs($this->admin, [], 'api');

        $response = $this->jsonApi()
            ->withData($data)
            ->post($this->route)
            // ->dump()
            ->assertStatus(201);

        $response->assertJsonStructure(static::jsonApiStructure());

        $id = $response->json('data.id');

        $this->assertDatabaseHas('plus', [
            'id' => $id,
            'slug' => null,
            'stock' => 0,
        ]);
    }

    #[Test]
    public function admin_user_can_store_plu_with_slug_attribute(): void
    {
        // $this->withExceptionHandling();

        $attribute = 'slug';

        $plu = Plu::factory()
            ->make([
                $attribute => $value = 'unique-slug',
            ]);

        array_push($this->attributes, $attribute);

        $data = $this->jsonApiData($this->attributes, $plu);

        Passport::actingAs($this->admin, [], 'api');

        $response = $this->jsonApi()
            ->withData($data)
            ->post($this->route)
            // ->dump()
            ->assertStatus(201);

        $response->assertJsonStructure(static::jsonApiStructure());

        $id = $response->json('data.id');

        $this->assertDatabaseHas('plus', [
            'id' => $id,
            $attribute => $value,
        ]);
    }

    #[Test]
    public function admin_user_can_store_plu_with_stock_attribute(): void
    {
        // $this->withExceptionHandling();

        $attribute = 'stock';

        $plu = Plu::factory()
            ->make([
                $attribute => $value = 10,
            ]);

        array_push($this->attributes, $attribute);

        $data = $this->jsonApiData($this->attributes, $plu);

        Passport::actingAs($this->admin, [], 'api');

        $response = $this->jsonApi()
            ->withData($data)
            ->post($this->route)
            // ->dump()
            ->assertStatus(201);

        $response->assertJsonStructure(static::jsonApiStructure());

        $id = $response->json('data.id');

        $this->assertDatabaseHas('plus', [
            'id' => $id,
            $attribute => $value,
        ]);
    }

    #[Test]
    public function admin_user_can_store_plu_with_products_relationship(): void
    {
        // $this->withExceptionHandling();

        $plu = Plu::factory()
            ->make();

        $product = Product::factory()->create();

        $related = [
            'products' => [
                $product->id
            ],
        ];

        $data = $this->jsonApiDataWithRelationships($related, $this->attributes, $plu);

        Passport::actingAs($this->admin, [], 'api');

        $response = $this->jsonApi()
            ->withData($data)
            ->post($this->route)
            // ->dump()
            ->assertStatus(201);

        $response->assertJsonStructure(static::jsonApiStructure());

        $id = $response->json('data.id');

        $this->assertDatabaseHas('model_has_plus', [
            'model_type' => Product::class,
            'model_id' => $product->id,
            'plu_id' => $id,
        ]);
    }

    #[Test]
    public function admin_user_can_store_plu_with_variants_relationship(): void
    {
        // $this->withExceptionHandling();

        $plu = Plu::factory()
            ->make();

        $variant = ProductVariant::factory()
            ->forProduct()
            ->create();

        $related = [
            'product-variants' => [
                $variant->id
            ],
        ];

        $data = $this->jsonApiDataWithRelationships($related, $this->attributes, $plu);

        Passport::actingAs($this->admin, [], 'api');

        $response = $this->jsonApi()
            ->withData($data)
            ->post($this->route)
            // ->dump()
            ->assertStatus(201);

        $response->assertJsonStructure(static::jsonApiStructure());

        $id = $response->json('data.id');

        $this->assertDatabaseHas('model_has_plus', [
            'model_type' => ProductVariant::class,
            'model_id' => $variant->id,
            'plu_id' => $id,
        ]);
    }

    #[Test]
    public function plu_price_is_json_api_number(): void
    {
        // $this->withExceptionHandling();

        $attribute = 'price';

        $plu = Plu::factory()
            ->make();

        array_push($this->attributes, $attribute);

        $data = $this->jsonApiData($this->attributes, $plu);

        $data['attributes'][$attribute] = '3.99';

        Passport::actingAs($this->admin, [], 'api');

        $response = $this->jsonApi()
            ->withData($data)
            ->post($this->route)
            // ->dump()
            ->assertStatus(422);
    }

    #[Test]
    public function plu_price_is_float_2_decimal(): void
    {
        // $this->withExceptionHandling();

        $attribute = 'price';

        $plu = Plu::factory()
            ->make([
                $attribute => $value = 3.999,
            ]);

        array_push($this->attributes, $attribute);

        $data = $this->jsonApiData($this->attributes, $plu);

        Passport::actingAs($this->admin, [], 'api');

        $response = $this->jsonApi()
            ->withData($data)
            ->post($this->route)
            // ->dump()
            ->assertStatus(422);
    }

    #[Test]
    public function plu_price_is_positive(): void
    {
        // $this->withExceptionHandling();

        $attribute = 'price';

        $plu = Plu::factory()
            ->make([
                $attribute => $value = -3,
            ]);

        array_push($this->attributes, $attribute);

        $data = $this->jsonApiData($this->attributes, $plu);

        Passport::actingAs($this->admin, [], 'api');

        $response = $this->jsonApi()
            ->withData($data)
            ->post($this->route)
            // ->dump()
            ->assertStatus(422);
    }

    #[Test]
    public function plu_stock_is_json_api_number(): void
    {
        // $this->withExceptionHandling();

        $attribute = 'stock';

        $plu = Plu::factory()
            ->make();

        array_push($this->attributes, $attribute);

        $data = $this->jsonApiData($this->attributes, $plu);

        $data['attributes'][$attribute] = '3';

        Passport::actingAs($this->admin, [], 'api');

        $response = $this->jsonApi()
            ->withData($data)
            ->post($this->route)
            // ->dump()
            ->assertStatus(422);
    }

    #[Test]
    public function plu_stock_is_integer(): void
    {
        // $this->withExceptionHandling();

        $attribute = 'stock';

        $plu = Plu::factory()
            ->make();

        array_push($this->attributes, $attribute);

        $data = $this->jsonApiData($this->attributes, $plu);

        $data['attributes'][$attribute] = 3.99;

        Passport::actingAs($this->admin, [], 'api');

        $response = $this->jsonApi()
            ->withData($data)
            ->post($this->route)
            // ->dump()
            ->assertStatus(422);
    }

    #[Test]
    public function plu_stock_is_positive(): void
    {
        // $this->withExceptionHandling();

        $attribute = 'stock';

        $plu = Plu::factory()
            ->make([
                $attribute => $value = -3,
            ]);

        array_push($this->attributes, $attribute);

        $data = $this->jsonApiData($this->attributes, $plu);

        Passport::actingAs($this->admin, [], 'api');

        $response = $this->jsonApi()
            ->withData($data)
            ->post($this->route)
            // ->dump()
            ->assertStatus(422);
    }


    #[Test]
    public function plu_slug_is_unique(): void
    {
        // $this->withExceptionHandling();

        Plu::factory()->create([
            'slug' => 'unique-slug',
        ]);

        $plu = Plu::factory()
            ->make([
                'slug' => 'unique-slug',
            ]);

        array_push($this->attributes, 'slug');

        $data = $this->jsonApiData($this->attributes, $plu);

        Passport::actingAs($this->admin, [], 'api');

        $response = $this->jsonApi()
            ->withData($data)
            ->post($this->route)
            // ->dump()
            ->assertStatus(422);
    }

    #[Test]
    public function plu_sku_is_required(): void
    {
        // $this->withExceptionHandling();

        $plu = Plu::factory()
            ->make([
                'sku' => null
            ]);

        $data = $this->jsonApiData($this->attributes, $plu);

        Passport::actingAs($this->admin, [], 'api');

        $response = $this->jsonApi()
            ->withData($data)
            ->post($this->route)
            // ->dump()
            ->assertStatus(422);
    }

    #[Test]
    public function plu_sku_is_unique(): void
    {
        // $this->withExceptionHandling();

        Plu::factory()->create([
            'sku' => 'unique-sku',
        ]);

        $plu = Plu::factory()
            ->make([
                'sku' => 'unique-sku',
            ]);

        $data = $this->jsonApiData($this->attributes, $plu);

        Passport::actingAs($this->admin, [], 'api');

        $response = $this->jsonApi()
            ->withData($data)
            ->post($this->route)
            // ->dump()
            ->assertStatus(422);
    }

    #[Test]
    public function auth_user_can_not_store_plu(): void
    {
        // $this->withExceptionHandling();

        $plu = Plu::factory()
            ->make();

        $data = $this->jsonApiData($this->attributes, $plu);

        $user = User::factory()->create();

        Passport::actingAs($user, [], 'api');

        $response = $this->jsonApi()
            ->withData($data)
            ->post($this->route)
            // ->dump()
            ->assertStatus(403);
    }

    #[Test]
    public function guest_user_can_not_store_plu(): void
    {
        // $this->withExceptionHandling();

        $plu = Plu::factory()
            ->make();

        $data = $this->jsonApiData($this->attributes, $plu);

        $response = $this->jsonApi()
            ->withData($data)
            ->post($this->route)
            // ->dump()
            ->assertStatus(401);
    }
}
