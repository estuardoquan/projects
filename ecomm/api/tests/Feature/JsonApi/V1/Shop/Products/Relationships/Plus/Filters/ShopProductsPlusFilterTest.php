<?php

namespace Tests\Feature\JsonApi\V1\Shop\Products\Relationships\Plus\Filters;

use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class ShopProductsPlusFilterTest extends TestCase
{
    use RefreshDatabase;

    private Product $product;

    private string $route;

    private array $structure;

    public function setUp(): void
    {
        parent::setUp();

        $this->product = Product::factory()
            ->active()
            ->hasProductVariants(6)
            ->hasPlus(9)
            ->create();

        $variants =  $this->product->productVariants;
        $plus = $this->product->plus;

        // $c = $variants->count();

        // for ($i = 0; $i < $c; $i++) {
        //     $h = $c / 2;
        //     $p = ($i % $h) * $h;
        //     $r = [$plus[$p], $plus[$p + 1], $plus[$p + 2]];
        //     $v = $variants[$i];

        //     $v->plus()->attach($r);
        // }

        $variants[0]->plus()->attach([$plus[0], $plus[1], $plus[2]]);
        $variants[1]->plus()->attach([$plus[3], $plus[4], $plus[5]]);
        $variants[2]->plus()->attach([$plus[6], $plus[7], $plus[8]]);

        $variants[3]->plus()->attach([$plus[0], $plus[3], $plus[6]]);
        $variants[4]->plus()->attach([$plus[1], $plus[4], $plus[7]]);
        $variants[5]->plus()->attach([$plus[2], $plus[5], $plus[8]]);

        $this->route = route('v1.shop.products.plus', $this->product);
    }

    #[Test]
    public function guest_user_can_filter_shop_products_plus_based_on_variants(): void
    {
        $this->withoutExceptionHandling();

        $variants = $this->product->productVariants;

        $response = $this->jsonApi()
            ->filter(['variants' => [
                $variants[0]->key => $variants[0]->value,
                $variants[3]->key => $variants[3]->value,
            ]])
            ->get($this->route)
            // ->dump()
            ->assertStatus(200);

        $response->assertJsonStructure(static::jsonApiStructureIndex());
    }
}
