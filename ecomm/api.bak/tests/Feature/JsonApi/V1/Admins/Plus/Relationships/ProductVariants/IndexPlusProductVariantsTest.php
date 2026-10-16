<?php

namespace Tests\Feature\JsonApi\V1\Admins\Plus\Relationships\ProductVariants;

use App\Models\Plu;
use App\Models\ProductVariant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Passport\Passport;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class IndexPlusProductVariantsTest extends TestCase
{
    use RefreshDatabase;

    private Plu $plu;

    private string $route;

    private array $structure;

    public function setUp(): void
    {
        parent::setUp();

        $variant = ProductVariant::factory()
            ->forProduct()
            ->create();

        $this->plu = Plu::factory()
            ->hasAttached($variant)
            ->hasAttached($variant->product)
            ->create();

        $this->route = route('v1.admins.plus.product-variants', $this->plu);
    }

    #[Test]
    public function admin_user_can_index_plus_product_variants(): void
    {
        // $this->withoutExceptionHandling();

        Passport::actingAs($this->admin, [], 'api');

        $response = $this->jsonApi()
            ->get($this->route)
            // ->dump()
            ->assertStatus(200);

        $response->assertJsonStructure(
            static::jsonApiStructureIndexRelated()
        );
    }
    #[Test]
    public function auth_user_can_not_index_plus_product_variants(): void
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
    public function guest_user_can_not_index_plus_product_variants(): void
    {
        // $this->withoutExceptionHandling();

        $response = $this->jsonApi()
            ->get($this->route)
            // ->dump()
            ->assertStatus(401);
    }
}
