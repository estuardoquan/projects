<?php

namespace Tests\Feature\JsonApi\V1\Admins\Products;

use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Sequence;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Collection;
use Laravel\Passport\Passport;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class ShowProductTest extends TestCase
{
    use RefreshDatabase;

    private Collection $products;

    private Collection $routes;

    public function setUp(): void
    {
        parent::setUp();

        $this->products = Product::factory()
            ->count(3)
            ->state(
                new Sequence(
                    ['active' => true],
                    ['active' => false],
                )

            )->create();



        $this->routes = $this->products->mapWithKeys(function (Product $p) {
            return [$p->active ? 'active' : 'inactive' => route('v1.admins.products.show', $p)];
        });
    }

    #[Test]
    public function admin_user_can_read_any_products(): void
    {
        // $this->withoutExceptionHandling();

        Passport::actingAs($this->admin, [], 'api');

        $route = 'active';

        $response = $this->jsonApi()
            ->get($this->routes->get($route))
            // ->dump()
            ->assertStatus(200);

        $response->assertJsonStructure(static::jsonApiStructureRelated());

        $route = 'inactive';

        $response = $this->jsonApi()
            ->get($this->routes->get($route))
            // ->dump()
            ->assertStatus(200);

        $response->assertJsonStructure(static::jsonApiStructureRelated());
    }

    #[Test]
    public function auth_user_can_not_read_any_products(): void
    {
        // $this->withoutExceptionHandling();

        $user = User::factory()->create();

        Passport::actingAs($user, [], 'api');

        $route = 'active';

        $response = $this->jsonApi()
            ->get($this->routes->get($route))
            // ->dump()
            ->assertStatus(403);

        $route = 'inactive';

        $response = $this->jsonApi()
            ->get($this->routes->get($route))
            // ->dump()
            ->assertStatus(403);
    }

    #[Test]
    public function guest_user_can_not_read_inactive_products(): void
    {
        // $this->withoutExceptionHandling();
        $route = 'active';

        $response = $this->jsonApi()
            ->get($this->routes->get($route))
            // ->dump()
            ->assertStatus(401);

        $route = 'inactive';

        $response = $this->jsonApi()
            ->get($this->routes->get($route))
            // ->dump()
            ->assertStatus(401);
    }
}
