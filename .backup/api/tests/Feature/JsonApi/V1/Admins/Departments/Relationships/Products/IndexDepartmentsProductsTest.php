<?php

namespace Tests\Feature\JsonApi\V1\Admins\Departments\Relationships\Products;

use App\Models\Category;
use App\Models\Department;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Laravel\Passport\Passport;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class IndexDepartmentsProductsTest extends TestCase
{
    use RefreshDatabase;

    private Department $department;

    private string $route;

    private array $structure;

    public function setUp(): void
    {
        parent::setUp();

        $this->department = Department::factory()
            ->has(Category::factory()
                ->hasProducts())
            ->create();

        $this->route = route('v1.admins.departments.products', $this->department);
    }

    #[Test]
    public function admin_user_can_index_departments_products(): void
    {
        // $this->withoutExceptionHandling();

        Passport::actingAs($this->admin, [], 'api');

        $response = $this->jsonApi()
            ->get($this->route)
            // ->dump()
            ->assertStatus(200)
            ->assertJsonCount(1, 'data');

        $response->assertJsonStructure(static::jsonApiStructureIndexRelated());
    }


    #[Test]
    public function auth_user_can_not_index_departments_products(): void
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
    public function guest_user_can_not_index_departments_products(): void
    {
        // $this->withoutExceptionHandling();

        $response = $this->jsonApi()
            ->get($this->route)
            // ->dump()
            ->assertStatus(401);
    }
}
