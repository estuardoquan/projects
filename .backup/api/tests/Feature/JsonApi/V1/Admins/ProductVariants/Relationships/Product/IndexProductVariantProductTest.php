<?php

namespace Tests\Feature\JsonApi\V1\Admins\ProductVariants\Relationships\Product;

use App\Models\ProductVariant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Laravel\Passport\Passport;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class IndexProductVariantProductTest extends TestCase
{
    use RefreshDatabase;

    private ProductVariant $variant;

    private string $route;

    private array $structure;

    public function setUp(): void
    {
        parent::setUp();

        $this->variant = ProductVariant::factory()
            ->forProduct()
            ->create();

        $this->route = route(
            'v1.admins.product-variants.product',
            $this->variant
        );
    }

    #[Test]
    public function admin_user_can_index_products_variants_product(): void
    {
        // $this->withoutExceptionHandling();

        Passport::actingAs($this->admin, [], 'api');

        $response = $this->jsonApi()
            ->get($this->route)
            // ->dump()
            ->assertStatus(200);

        $response->assertJsonStructure(static::jsonApiStructureRelated());
    }

    #[Test]
    public function auth_user_can_not_index_products_variants_product(): void
    {
        // $this->withoutExceptionHandling();

        $user = User::factory()->create();

        Passport::actingAs($user, [], 'api');

        $response = $this->jsonApi()
            ->get($this->route)
            // ->dump()
            ->assertStatus(403);
    }

    #[Test]
    public function guest_user_can_not_index_products_variants_product(): void
    {
        // $this->withoutExceptionHandling();

        $response = $this->jsonApi()
            ->get($this->route)
            // ->dump()
            ->assertStatus(401);
    }
}
