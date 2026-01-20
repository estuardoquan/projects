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

class UpdateProductVariantTest extends TestCase
{
    use RefreshDatabase;

    private string $route;

    private array $attributes;

    private ProductVariant $variant;

    public function setUp(): void
    {
        parent::setUp();

        $this->attributes = [
            'key',
            'value',
        ];

        $this->variant = ProductVariant::factory()
            ->forProduct()
            ->create();

        $this->route = route(
            'v1.admins.product-variants.update',
            $this->variant
        );
    }

    #[Test]
    public function admin_user_can_update_product_variants_key(): void
    {
        // $this->withExceptionHandling();

        $attribute = 'key';

        $this->variant->{$attribute} = 'string';

        $data = $this->jsonApiData([$attribute], $this->variant);

        Passport::actingAs($this->admin, [], 'api');

        $response = $this->jsonApi()
            ->withData($data)
            ->patch($this->route)
            // ->dump()
            ->assertStatus(200);

        $response->assertJsonStructure(static::jsonApiStructureRelated());

        $this->assertDatabaseHas('product_variants', [
            'id' => $this->variant->id,
            $attribute => $this->variant->{$attribute},
        ]);
    }

    #[Test]
    public function admin_user_can_update_product_variants_value(): void
    {
        // $this->withExceptionHandling();

        $attribute = 'value';

        $this->variant->{$attribute} = 'string';

        $data = $this->jsonApiData([$attribute], $this->variant);

        Passport::actingAs($this->admin, [], 'api');

        $response = $this->jsonApi()
            ->withData($data)
            ->patch($this->route)
            // ->dump()
            ->assertStatus(200);

        $response->assertJsonStructure(static::jsonApiStructureRelated());

        $this->assertDatabaseHas('product_variants', [
            'id' => $this->variant->id,
            $attribute => $this->variant->{$attribute},
        ]);
    }

    #[Test]
    public function admin_user_can_update_product_variants_product(): void
    {
        // $this->withExceptionHandling();
        $product = Product::factory()->create();

        $related = [
            'product' => $product->id,
        ];

        $data = $this->jsonApiDataWithRelationships(
            $related,
            [],
            $this->variant
        );

        Passport::actingAs($this->admin, [], 'api');

        $response = $this->jsonApi()
            ->withData($data)
            ->patch($this->route)
            // ->dump()
            ->assertStatus(200);

        $response->assertJsonStructure(static::jsonApiStructureRelated());

        $this->assertDatabaseMissing('product_variants', [
            'id' => $this->variant->id,
            'product_id' => $product->id,
        ]);
    }

    #[Test]
    public function admin_user_can_not_update_product_variants_plus(): void
    {
        // $this->withExceptionHandling();
        $plu = Plu::factory()->create();

        $related = [
            'plus' => [$plu->id],
        ];

        $data = $this->jsonApiDataWithRelationships(
            $related,
            [],
            $this->variant
        );

        Passport::actingAs($this->admin, [], 'api');

        $response = $this->jsonApi()
            ->withData($data)
            ->patch($this->route)
            // ->dump()
            ->assertStatus(200);

        $response->assertJsonStructure(static::jsonApiStructureRelated());

        $this->assertDatabaseMissing('model_has_plus', [
            'model_type' => ProductVariant::class,
            'model_id' => $this->variant->id,
            'plu_id' => $plu->id,
        ]);
    }

    #[Test]
    public function auth_user_can_not_update_product_variants(): void
    {
        // $this->withExceptionHandling();

        $data = $this->jsonApiData(
            $this->attributes,
            $this->variant
        );

        $user = User::factory()->create();

        Passport::actingAs($user, [], 'api');

        $response = $this->jsonApi()
            ->withData($data)
            ->patch($this->route)
            // ->dump()
            ->assertStatus(403);
    }

    #[Test]
    public function guest_user_can_not_update_product_variants(): void
    {
        // $this->withExceptionHandling();

        $data = $this->jsonApiData(
            $this->attributes,
            $this->variant
        );

        $response = $this->jsonApi()
            ->withData($data)
            ->patch($this->route)
            // ->dump()
            ->assertStatus(401);
    }
}
