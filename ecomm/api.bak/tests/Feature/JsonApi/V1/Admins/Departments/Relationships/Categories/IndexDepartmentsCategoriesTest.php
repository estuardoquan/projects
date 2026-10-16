<?php

namespace Tests\Feature\JsonApi\V1\Admins\Departments\Relationships\Categories;

use App\Models\Department;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Passport\Passport;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class IndexDepartmentsCategoriesTest extends TestCase
{
    use RefreshDatabase;

    private Department $department;

    private string $route;

    private array $structure;

    public function setUp(): void
    {
        parent::setUp();

        $this->department = Department::factory()
            ->hasCategories(1)
            ->create();

        $this->route = route('v1.admins.departments.categories', $this->department);
    }

    #[Test]
    public function admin_user_can_index_departments_categories(): void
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
    public function auth_user_can_not_index_departments_categories(): void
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
    public function guest_user_can_not_index_departments_categories(): void
    {
        // $this->withoutExceptionHandling();

        $response = $this->jsonApi()
            ->get($this->route)
            // ->dump()
            ->assertStatus(401);
    }
}
