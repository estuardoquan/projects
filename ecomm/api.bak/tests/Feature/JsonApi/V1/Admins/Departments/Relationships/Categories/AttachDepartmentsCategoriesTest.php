<?php

namespace Tests\Feature\JsonApi\V1\Admins\Departments\Relationships\Categories;

use App\Models\Category;
use App\Models\Department;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Collection;
use Laravel\Passport\Passport;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class AttachDepartmentsCategoriesTest extends TestCase
{
    use RefreshDatabase;

    private Department $department;

    private Collection $categories;

    private string $route;

    private array $structure;

    private array $data;

    public function setUp(): void
    {
        parent::setUp();

        $this->categories = Category::factory()
            ->count(2)
            ->create();

        $this->data = $this->categories->map(function (Category $p) {
            return [
                'type' => 'categories',
                'id' => $p->id,
            ];
        })->toArray();

        $this->department = Department::factory()
            ->create();

        $this->route = route('v1.admins.departments.categories.attach', $this->department);
    }

    #[Test]
    public function admin_user_can_attach_departments_categories_relationships(): void
    {
        // $this->withoutExceptionHandling();

        Passport::actingAs($this->admin, [], 'api');

        $response = $this->jsonApi()
            ->withData($this->data)
            ->post($this->route)
            // ->dump()
            ->assertStatus(204);

        $this->assertDatabaseHas('categories', [
            'id' => $this->categories->first()->id,
            'department_id' => $this->department->id,
        ]);

        $this->assertDatabaseHas('categories', [
            'id' => $this->categories->last()->id,
            'department_id' => $this->department->id,
        ]);
    }

    #[Test]
    public function auth_user_can_not_attach_departments_categories_relationships(): void
    {
        // $this->withoutExceptionHandling();

        $user = User::factory()->create();

        Passport::actingAs($user, [], 'api');

        $response = $this->jsonApi()
            ->withData($this->data)
            ->post($this->route)
            // ->dump()
            ->assertStatus(403);
    }

    #[Test]
    public function guest_user_can_attach_departments_categories_relationships(): void
    {
        // $this->withoutExceptionHandling();

        $response = $this->jsonApi()
            ->withData($this->data)
            ->post($this->route)
            // ->dump()
            ->assertStatus(401);
    }
}
