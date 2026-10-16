<?php

namespace Tests\Feature\JsonApi\V1\Admins\Categories;

use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Sequence;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Collection;
use Laravel\Passport\Passport;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class ShowCategoriesTest extends TestCase
{
    use RefreshDatabase;

    private Collection $categories;

    private Collection $routes;

    public function setUp(): void
    {
        parent::setUp();

        $this->categories = Category::factory()
            ->count(2)
            ->state(
                new Sequence(
                    ['active' => true],
                    ['active' => false],
                )
            )->create();

        $this->routes = $this->categories->mapWithKeys(function (Category $d) {
            return [$d->active ? 'active' : 'inactive' => route('v1.admins.categories.show', $d)];
        });
    }

    #[Test]
    public function admin_user_can_read_any_categories(): void
    {
        // $this->withoutExceptionHandling();

        Passport::actingAs($this->admin, [], 'api');

        $route = 'active';

        $response = $this->jsonApi()
            ->get($this->routes->get($route))
            // ->dump()
            ->assertStatus(200);

        $route = 'inactive';

        $response = $this->jsonApi()
            ->get($this->routes->get($route))
            // ->dump()
            ->assertStatus(200);
    }

    #[Test]
    public function auth_user_can_not_read_any_categories(): void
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
    public function guest_user_can_not_read_any_categories(): void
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
