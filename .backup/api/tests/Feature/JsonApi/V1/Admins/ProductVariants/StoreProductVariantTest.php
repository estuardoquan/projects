<?php

namespace Tests\Feature\JsonApi\V1\Admins\ProductVariants;

use App\Models\Plu;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Laravel\Passport\Passport;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class StoreProductVariantTest extends TestCase
{
    use RefreshDatabase;

    private Product $product;

    private string $route;

    private array $attributes;

    private array $related;

    public function setUp(): void
    {
        parent::setUp();

        $this->product = Product::factory()
            ->create();

        $this->related = [
            'product' => $this->product->id
        ];

        $this->attributes = [
            'key',
            'value',
        ];

        $this->route = route('v1.admins.product-variants.store');
    }

    #[Test]
    public function admin_user_can_store_product_variants_min(): void
    {
        // $this->withExceptionHandling();

        $variant = ProductVariant::factory()
            ->make();

        $data = $this->jsonApiDataWithRelationships(
            $this->related,
            $this->attributes,
            $variant
        );

        Passport::actingAs($this->admin, [], 'api');

        $response = $this->jsonApi()
            ->withData($data)
            ->post($this->route)
            // ->dump()
            ->assertStatus(201);

        $response->assertJsonStructure(static::jsonApiStructureRelated());

        $id = $response->json('data.id');

        $this->assertDatabaseHas('product_variants', [
            'id' => $id,
            'product_id' => $this->product->id,
        ]);
    }


    #[Test]
    public function admin_user_can_store_product_variants_with_plu(): void
    {
        // $this->withExceptionHandling();

        $plu = Plu::factory()->create();

        $variant = ProductVariant::factory()
            ->make();

        $related = array_merge($this->related, [
            'plus' => [$plu->id],
        ]);

        $data = $this->jsonApiDataWithRelationships(
            $related,
            $this->attributes,
            $variant
        );

        Passport::actingAs($this->admin, [], 'api');

        $response = $this->jsonApi()
            ->withData($data)
            ->post($this->route)
            // ->dump()
            ->assertStatus(201);

        $response->assertJsonStructure(static::jsonApiStructureRelated());

        $id = $response->json('data.id');

        $this->assertDatabaseHas('product_variants', [
            'id' => $id,
            'product_id' => $this->product->id,
        ]);

        $this->assertDatabaseHas('model_has_plus', [
            'model_type' => ProductVariant::class,
            'model_id' => $id,
            'plu_id' => $plu->id,
        ]);
    }

    #[Test]
    public function product_variants_key_is_required(): void
    {
        // $this->withExceptionHandling();

        $attribute = 'key';

        $variant = ProductVariant::factory()
            ->make([
                $attribute => $value = null,
            ]);

        $data = $this->jsonApiDataWithRelationships(
            $this->related,
            $this->attributes,
            $variant
        );

        Passport::actingAs($this->admin, [], 'api');

        $response = $this->jsonApi()
            ->withData($data)
            ->post($this->route)
            // ->dump()
            ->assertStatus(422);
    }

    #[Test]
    public function product_variants_key_is_string(): void
    {
        // $this->withExceptionHandling();

        $attribute = 'key';

        $variant = ProductVariant::factory()
            ->make([
                $attribute => $value = 2,
            ]);

        $data = $this->jsonApiDataWithRelationships(
            $this->related,
            $this->attributes,
            $variant
        );

        Passport::actingAs($this->admin, [], 'api');

        $response = $this->jsonApi()
            ->withData($data)
            ->post($this->route)
            // ->dump()
            ->assertStatus(422);
    }

    #[Test]
    public function product_variants_value_is_required(): void
    {
        // $this->withExceptionHandling();

        $attribute = 'value';

        $variant = ProductVariant::factory()
            ->make([
                $attribute => $value = null,
            ]);

        $data = $this->jsonApiDataWithRelationships(
            $this->related,
            $this->attributes,
            $variant
        );

        Passport::actingAs($this->admin, [], 'api');

        $response = $this->jsonApi()
            ->withData($data)
            ->post($this->route)
            // ->dump()
            ->assertStatus(422);
    }

    #[Test]
    public function product_variants_value_is_string(): void
    {
        // $this->withExceptionHandling();

        $attribute = 'value';

        $variant = ProductVariant::factory()
            ->make([
                $attribute => $value = 2,
            ]);

        $data = $this->jsonApiDataWithRelationships(
            $this->related,
            $this->attributes,
            $variant
        );

        Passport::actingAs($this->admin, [], 'api');

        $response = $this->jsonApi()
            ->withData($data)
            ->post($this->route)
            // ->dump()
            ->assertStatus(422);
    }

    #[Test]
    public function product_variants_relationship_product_is_required(): void
    {
        // $this->withExceptionHandling();

        $variant = ProductVariant::factory()
            ->make();

        $data = $this->jsonApiData(
            $this->attributes,
            $variant
        );

        Passport::actingAs($this->admin, [], 'api');

        $response = $this->jsonApi()
            ->withData($data)
            ->post($this->route)
            // ->dump()
            ->assertStatus(422);
    }

    #[Test]
    public function product_variants_relationship_product_is_to_one(): void
    {
        // $this->withExceptionHandling();

        $related = [
            'product' => [$this->product->id]
        ];

        $variant = ProductVariant::factory()
            ->make();

        $data = $this->jsonApiDataWithRelationships(
            $related,
            $this->attributes,
            $variant
        );

        Passport::actingAs($this->admin, [], 'api');

        $response = $this->jsonApi()
            ->withData($data)
            ->post($this->route)
            // ->dump()
            ->assertStatus(400);
    }

    #[Test]
    public function product_variants_relationship_plus_is_to_many(): void
    {
        // $this->withExceptionHandling();

        $plu = Plu::factory()->create();

        $this->product->plus()->attach($plu);

        $related = array_merge($this->related, [
            'plus' => $plu->id,
        ]);

        $variant = ProductVariant::factory()
            ->make();

        $data = $this->jsonApiDataWithRelationships(
            $related,
            $this->attributes,
            $variant
        );

        Passport::actingAs($this->admin, [], 'api');

        $response = $this->jsonApi()
            ->withData($data)
            ->post($this->route)
            // ->dump()
            ->assertStatus(400);
    }


    #[Test]
    public function auth_user_can_not_store_product_variants(): void
    {
        // $this->withExceptionHandling();

        $variant = ProductVariant::factory()
            ->make();

        $data = $this->jsonApiDataWithRelationships(
            $this->related,
            $this->attributes,
            $variant
        );

        $user = User::factory()->create();

        Passport::actingAs($user, [], 'api');

        $response = $this->jsonApi()
            ->withData($data)
            ->post($this->route)
            // ->dump()
            ->assertStatus(403);
    }

    #[Test]
    public function guest_user_can_not_store_product_variants(): void
    {
        // $this->withExceptionHandling();

        $variant = ProductVariant::factory()
            ->make();

        $data = $this->jsonApiDataWithRelationships(
            $this->related,
            $this->attributes,
            $variant
        );

        $response = $this->jsonApi()
            ->withData($data)
            ->post($this->route)
            // ->dump()
            ->assertStatus(401);
    }
}
