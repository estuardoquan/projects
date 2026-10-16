<?php

namespace Tests\Feature\JsonApi\V1\Admins\ProductVariants\Relationships\Plus;

use App\Models\Plu;
use App\Models\ProductVariant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Passport\Passport;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class IndexProductVariantPlusTest extends TestCase
{
    use RefreshDatabase;

    private ProductVariant $variant;

    private string $route;

    public function setUp(): void
    {
        parent::setUp();

        $plu = Plu::factory()->create();

        $this->variant = ProductVariant::factory()
            ->forProduct()
            ->hasAttached($plu)
            ->create();

        $this->route = route('v1.admins.product-variants.plus', $this->variant);
    }

    #[Test]
    public function admin_user_can_index_product_variants_plus(): void
    {
        // $this->withoutExceptionHandling();

        Passport::actingAs($this->admin, [], 'api');

        $response = $this->jsonApi()
            ->get($this->route)
            // ->dump()
            ->assertStatus(200);

        $response->assertJsonStructure(static::jsonApiStructureIndex());
    }

    #[Test]
    public function auth_user_can_not_index_product_variants_plus(): void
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
    public function guest_user_can_not_index_product_variants_plus(): void
    {
        // $this->withoutExceptionHandling();

        $response = $this->jsonApi()
            ->get($this->route)
            // ->dump()
            ->assertStatus(401);
    }
}
