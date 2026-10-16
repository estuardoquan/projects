<?php

namespace Tests\Feature\JsonApi\V1\Admins\Plus;

use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\Plu;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Passport\Passport;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class UpdatePluTest extends TestCase
{
    use RefreshDatabase;

    private string $route;

    private array $attributes;

    private Plu $plu;

    public function setUp(): void
    {
        parent::setUp();

        $this->attributes = [
            'price',
            'sku',
        ];

        $this->plu = Plu::factory()
            ->create();


        $this->route = route('v1.admins.plus.update', $this->plu);
    }

    #[Test]
    public function admin_user_can_update_plu_price(): void
    {
        // $this->withExceptionHandling();

        $attribute = 'price';

        $this->plu->{$attribute} = 3.99;

        $data = $this->jsonApiData([$attribute], $this->plu);

        Passport::actingAs($this->admin, [], 'api');

        $response = $this->jsonApi()
            ->withData($data)
            ->patch($this->route)
            // ->dump()
            ->assertStatus(200);

        $response->assertJsonStructure(static::jsonApiStructureRelated());

        $this->assertDatabaseHas('plus', [
            'id' => $this->plu->id,
            $attribute => $this->plu->{$attribute},
        ]);
    }

    #[Test]
    public function admin_user_can_update_plu_sku(): void
    {
        // $this->withExceptionHandling();

        $attribute = 'sku';

        $this->plu->{$attribute} = 'unique-sku';

        $data = $this->jsonApiData([$attribute], $this->plu);

        Passport::actingAs($this->admin, [], 'api');

        $response = $this->jsonApi()
            ->withData($data)
            ->patch($this->route)
            // ->dump()
            ->assertStatus(200);

        $response->assertJsonStructure(static::jsonApiStructureRelated());

        $this->assertDatabaseHas('plus', [
            'id' => $this->plu->id,
            $attribute => $this->plu->{$attribute},
        ]);
    }

    #[Test]
    public function admin_user_can_update_plu_slug(): void
    {
        // $this->withExceptionHandling();

        $attribute = 'slug';

        $this->plu->{$attribute} = 'unique-slug';

        $data = $this->jsonApiData([$attribute], $this->plu);

        Passport::actingAs($this->admin, [], 'api');

        $response = $this->jsonApi()
            ->withData($data)
            ->patch($this->route)
            // ->dump()
            ->assertStatus(200);

        $response->assertJsonStructure(static::jsonApiStructureRelated());

        $this->assertDatabaseHas('plus', [
            'id' => $this->plu->id,
            $attribute => $this->plu->{$attribute},
        ]);
    }

    #[Test]
    public function admin_user_can_update_plu_stock(): void
    {
        // $this->withExceptionHandling();

        $attribute = 'stock';

        $this->plu->{$attribute} = 4;

        $data = $this->jsonApiData([$attribute], $this->plu);

        Passport::actingAs($this->admin, [], 'api');

        $response = $this->jsonApi()
            ->withData($data)
            ->patch($this->route)
            // ->dump()
            ->assertStatus(200);

        $response->assertJsonStructure(static::jsonApiStructureRelated());

        $this->assertDatabaseHas('plus', [
            'id' => $this->plu->id,
            $attribute => $this->plu->{$attribute},
        ]);
    }

    #[Test]
    public function admin_user_can_not_update_plu_products(): void
    {
        // $this->withExceptionHandling();

        $product = Product::factory()->create();

        $related = [
            'products' => [
                $product->id,
            ],
        ];

        $data = $this->jsonApiDataWithRelationships(
            $related,
            $this->attributes,
            $this->plu
        );

        Passport::actingAs($this->admin, [], 'api');

        $response = $this->jsonApi()
            ->withData($data)
            ->patch($this->route)
            // ->dump()
            ->assertStatus(200);

        $response->assertJsonStructure(static::jsonApiStructureRelated());

        $this->assertDatabaseMissing('model_has_plus', [
            'model_id' => $product->id,
            'model_type' => Product::class,
            'plu_id' => $this->plu->id,
        ]);
    }

    #[Test]
    public function admin_user_can_not_update_plu_product_variants(): void
    {
        // $this->withExceptionHandling();

        $variant = ProductVariant::factory()
            ->forProduct()
            ->create();

        $related = [
            'product-variants' => [
                $variant->id,
            ],
        ];

        $data = $this->jsonApiDataWithRelationships(
            $related,
            $this->attributes,
            $this->plu
        );

        Passport::actingAs($this->admin, [], 'api');

        $response = $this->jsonApi()
            ->withData($data)
            ->patch($this->route)
            // ->dump()
            ->assertStatus(200);

        $response->assertJsonStructure(static::jsonApiStructureRelated());

        $this->assertDatabaseMissing('model_has_plus', [
            'model_id' => $variant->id,
            'model_type' => ProductVariant::class,
            'plu_id' => $this->plu->id,
        ]);
    }


    #[Test]
    public function admin_user_can_not_update_plu_order_details(): void
    {
        // $this->withExceptionHandling();

        $detail = OrderDetail::factory()
            ->for(Order::factory()->forUser())
            ->forProduct()
            ->create();

        $related = [
            'order-details' => [
                $detail->id,
            ],
        ];

        $data = $this->jsonApiDataWithRelationships(
            $related,
            $this->attributes,
            $this->plu
        );

        Passport::actingAs($this->admin, [], 'api');

        $response = $this->jsonApi()
            ->withData($data)
            ->patch($this->route)
            // ->dump()
            ->assertStatus(200);

        $response->assertJsonStructure(static::jsonApiStructureRelated());

        $this->assertDatabaseMissing('model_has_plus', [
            'model_id' => $detail->id,
            'model_type' => OrderDetail::class,
            'plu_id' => $this->plu->id,
        ]);
    }

    #[Test]
    public function auth_user_can_not_update_plu(): void
    {
        // $this->withExceptionHandling();

        $data = $this->jsonApiData($this->attributes, $this->plu);

        $user = User::factory()->create();

        Passport::actingAs($user, [], 'api');

        $response = $this->jsonApi()
            ->withData($data)
            ->patch($this->route)
            // ->dump()
            ->assertStatus(403);
    }

    #[Test]
    public function guest_user_can_not_update_plu(): void
    {
        // $this->withExceptionHandling();

        $data = $this->jsonApiData($this->attributes, $this->plu);

        $response = $this->jsonApi()
            ->withData($data)
            ->patch($this->route)
            // ->dump()
            ->assertStatus(401);
    }
}
