<?php

namespace Tests\Feature\JsonApi\V1\Admins\ProductVariants\Relationships\Plus;

use App\Models\Plu;
use App\Models\ProductVariant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Passport\Passport;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class DetachProductVariantPlusTest extends TestCase
{
    use RefreshDatabase;

    private Plu $plu;

    private ProductVariant $variant;

    private string $route;

    private array $data;

    public function setUp(): void
    {
        parent::setUp();

        $this->plu = Plu::factory()->create();

        $this->variant = ProductVariant::factory()
            ->forProduct()
            ->hasAttached($this->plu)
            ->create();

        $this->data = [
            [
                'type' => 'plus',
                'id' => $this->plu->id
            ]
        ];

        $this->route = route(
            'v1.admins.product-variants.plus.detach',
            $this->variant
        );
    }

    #[Test]
    public function admin_user_can_detach_product_variants_plus(): void
    {
        // $this->withoutExceptionHandling();

        Passport::actingAs($this->admin, [], 'api');

        $response = $this->jsonApi()
            ->withData($this->data)
            ->delete($this->route)
            // ->dump()
            ->assertStatus(204);

        $this->assertDatabaseMissing('model_has_plus', [
            'model_type' => ProductVariant::class,
            'model_id' => $this->variant->id,
            'plu_id' => $this->plu->id,
        ]);
    }

    #[Test]
    public function auth_user_can_not_detach_product_variants_plus(): void
    {
        // $this->withoutExceptionHandling();

        $user = User::factory()->create();

        Passport::actingAs($user, [], 'api');

        $response = $this->jsonApi()
            ->withData($this->data)
            ->delete($this->route)
            // ->dump()
            ->assertStatus(403);
    }

    #[Test]
    public function guest_user_can_not_detach_product_variants_plus(): void
    {
        // $this->withoutExceptionHandling();

        $response = $this->jsonApi()
            ->withData($this->data)
            ->delete($this->route)
            // ->dump()
            ->assertStatus(401);
    }
}
