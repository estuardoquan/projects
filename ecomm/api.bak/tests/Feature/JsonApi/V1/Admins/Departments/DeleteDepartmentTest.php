<?php

namespace Tests\Feature\JsonApi\V1\Admins\Departments;

use App\Models\Department;
use App\Models\Category;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Passport\Passport;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class DeleteDepartmentTest extends TestCase
{
    use RefreshDatabase;

    private Department $department;

    private Category $category;

    private string $route;

    public function setUp(): void
    {
        parent::setUp();


        $this->department = Department::factory()
            ->create();

        $this->category = Category::factory()
            ->for($this->department)
            ->create();

        $this->route = route('v1.admins.departments.destroy', $this->department);
    }

    #[Test]
    public function admin_user_can_delete_any_departments(): void
    {
        // $this->withoutExceptionHandling();

        Passport::actingAs($this->admin, [], 'api');

        $response = $this->jsonApi()
            ->delete($this->route)
            // ->dump()
            ->assertStatus(204);

        $this->assertDatabaseMissing('departments', [
            'id' => $this->department->id,
        ]);

        $this->assertDatabaseMissing('categories', [
            'department_id' => $this->department->id,
            'id' => $this->category->id,
        ]);

        $this->assertDatabaseHas('categories', [
            'department_id' => null,
            'id' => $this->category->id,
        ]);
    }

    #[Test]
    public function auth_user_can_not_delete_any_departments(): void
    {
        // $this->withoutExceptionHandling();

        $user = User::factory()->create();

        Passport::actingAs($user, [], 'api');

        $response = $this->jsonApi()
            ->delete($this->route)
            // ->dump()
            ->assertStatus(403);
    }

    #[Test]
    public function guest_user_can_not_delete_any_departments(): void
    {
        // $this->withoutExceptionHandling();

        $response = $this->jsonApi()
            ->delete($this->route)
            // ->dump()
            ->assertStatus(401);
    }
}
