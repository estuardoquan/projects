<?php

namespace Tests\Feature\JsonApi\V1\Shop\Departments;

use App\Models\Department;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Sequence;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Collection;
use Laravel\Passport\Passport;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class ShowShopDepartmentsTest extends TestCase
{
    use RefreshDatabase;

    private Collection $departments;

    private Collection $routes;

    public function setUp(): void
    {
        parent::setUp();

        $this->departments = Department::factory()
            ->count(2)
            ->state(
                new Sequence(
                    ['active' => true],
                    ['active' => false],
                )

            )->create();

        $this->routes = $this->departments->mapWithKeys(function (Department $d) {
            return [$d->active ? 'active' : 'inactive' => route('v1.shop.departments.show', $d)];
        });
    }

    #[Test]
    public function auth_user_can_not_read_inactive_shop_departments(): void
    {
        // $this->withoutExceptionHandling();

        $user = User::factory()->create();

        Passport::actingAs($user, [], 'api');

        $route = $this->routes->get('inactive');

        $response = $this->jsonApi()
            ->get($route)
            // ->dump()
            ->assertStatus(404);
    }

    #[Test]
    public function guest_user_can_not_read_inactive_shop_departments(): void
    {
        // $this->withoutExceptionHandling();

        $route = $this->routes->get('inactive');

        $response = $this->jsonApi()
            ->get($route)
            // ->dump()
            ->assertStatus(404);
    }

    #[Test]
    public function auth_user_can_read_active_shop_departments(): void
    {
        // $this->withoutExceptionHandling();

        $user = User::factory()->create();

        Passport::actingAs($user, [], 'api');

        $route = $this->routes->get('active');

        $response = $this->jsonApi()
            ->get($route)
            // ->dump()
            ->assertStatus(200);

        $response->assertJsonStructure(static::jsonApiStructureRelated());
    }

    #[Test]
    public function guest_user_can_read_active_shop_departments(): void
    {
        // $this->withoutExceptionHandling();

        $route = $this->routes->get('active');

        $response = $this->jsonApi()
            ->get($route)
            // ->dump()
            ->assertStatus(200);

        $response->assertJsonStructure(static::jsonApiStructureRelated());
    }
}
