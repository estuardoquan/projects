<?php

namespace Tests\Feature\JsonApi\V1\Admins\Products\Relationships\Variants;

use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Passport\Passport;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class IndexProductsVariantsTest extends TestCase
{
    use RefreshDatabase;

    private Product $product;

    private string $route;

    private array $structure;

    public function setUp(): void
    {
        parent::setUp();

        $this->product = Product::factory()
            ->hasProductVariants()
            ->create();

        $this->route = route('v1.admins.products.variants', $this->product);
    }
    #[Test]
    public function admin_user_can_index_products_variants(): void
    {
        // $this->withoutExceptionHandling();

        Passport::actingAs($this->admin, [], 'api');

        $response = $this->jsonApi()
            ->get($this->route)
            // ->dump()
            ->assertStatus(200);

        $response->assertJsonStructure(static::jsonApiStructureIndexRelated());
    }
    #[Test]
    public function auth_user_can_not_index_products_variants(): void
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
    public function guest_user_can_not_index_products_variants(): void
    {
        // $this->withoutExceptionHandling();

        $response = $this->jsonApi()
            ->get($this->route)
            // ->dump()
            ->assertStatus(401);
    }
}
