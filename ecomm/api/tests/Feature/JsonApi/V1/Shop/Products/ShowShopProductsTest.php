<?php

namespace Tests\Feature\JsonApi\V1\Shop\Products;

use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Sequence;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Collection;
use Laravel\Passport\Passport;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class ShowShopProductsTest extends TestCase
{
    use RefreshDatabase;

    private Collection $products;

    private Collection $routes;

    public function setUp(): void
    {
        parent::setUp();

        $this->products = Product::factory()
            ->count(2)
            ->state(
                new Sequence(
                    ['active' => true],
                    ['active' => false],
                )
            )->create();

        $this->routes = $this->products->mapWithKeys(function (Product $p) {
            return [$p->active ? 'active' : 'inactive' => route('v1.shop.products.show', $p)];
        });
    }

    #[Test]
    public function auth_user_can_not_read_inactive_shop_products(): void
    {
        // $this->withoutExceptionHandling();

        $user = User::factory()->create();

        Passport::actingAs($user, [], 'api');

        $response = $this->jsonApi()
            ->get($this->routes->get('inactive'))
            // ->dump()
            ->assertStatus(404);
    }

    #[Test]
    public function guest_user_can_not_read_inactive_shop_products(): void
    {
        // $this->withoutExceptionHandling();

        $response = $this->jsonApi()
            ->get($this->routes->get('inactive'))
            // ->dump()
            ->assertStatus(404);
    }

    #[Test]
    public function user_can_read_active_shop_products(): void
    {
        // $this->withoutExceptionHandling();

        $user = User::factory()->create();

        Passport::actingAs($user, [], 'api');

        $response = $this->jsonApi()
            ->get($this->routes->get('active'))
            // ->dump()
            ->assertStatus(200);

        $response->assertJsonStructure(static::jsonApiStructureRelated());
    }

    #[Test]
    public function guest_user_can_read_shop_products(): void
    {
        // $this->withoutExceptionHandling();

        $response = $this->jsonApi()
            ->get($this->routes->get('active'))
            // ->dump()
            ->assertStatus(200);

        $response->assertJsonStructure(static::jsonApiStructureRelated());
    }
}
