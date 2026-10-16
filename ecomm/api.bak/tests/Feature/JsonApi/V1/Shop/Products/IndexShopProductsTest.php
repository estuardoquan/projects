<?php

namespace Tests\Feature\JsonApi\V1\Shop\Products;

use App\Models\Department;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Sequence;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Collection;
use Laravel\Passport\Passport;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class IndexShopProductsTest extends TestCase
{
    use RefreshDatabase;

    private Collection $products;

    private string $route;

    public function setUp(): void
    {
        parent::setUp();

        // $d = Department::factory()
        //     ->active()
        //     ->has(
        //         Product::factory()
        //             ->active()
        //             ->hasProductVariants(2)
        //             ->hasPlus(2)
        //     )->create();

        // $p = $d->products->first();

        // $v = $p->productVariants;
        // $u = $p->plus;

        // $v->first()->plus()->attach($u->first());
        // $v->last()->plus()->attach($u->first());


        $this->products = Product::factory()
            ->count(2)
            ->state(
                new Sequence(
                    ['active' => true],
                    ['active' => false],
                )
            )->create();

        $this->route = route('v1.shop.products.index');
    }

    #[Test]
    public function auth_user_can_index_active_shop_products(): void
    {
        // $this->withoutExceptionHandling();

        $user = User::factory()->create();

        Passport::actingAs($user, [], 'api');

        $response = $this->jsonApi()
            ->get($this->route)
            // ->dump()
            ->assertStatus(200)
            ->assertJsonCount(1, 'data');

        $response->assertJsonStructure(static::jsonApiStructureIndexRelated());
    }

    #[Test]
    public function guest_user_can_index_active_shop_products(): void
    {
        // $this->withoutExceptionHandling();

        $response = $this->jsonApi()
            ->get($this->route)
            // ->dump()
            ->assertStatus(200)
            ->assertJsonCount(1, 'data');

        $response->assertJsonStructure(static::jsonApiStructureIndexRelated());
    }
}
