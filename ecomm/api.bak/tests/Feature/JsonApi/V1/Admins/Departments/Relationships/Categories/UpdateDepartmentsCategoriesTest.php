<?php

namespace Tests\Feature\JsonApi\V1\Admins\Departments\Relationships\Categories;

use App\Models\Department;
use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Sequence;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Collection;
use Laravel\Passport\Passport;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class UpdateDepartmentsCategoriesTest extends TestCase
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

        $this->department = Department::factory()
            ->create();

        $this->categories = Category::factory()
            ->count(2)
            ->state(new Sequence(
                ['department_id' => $this->department->id],
                ['department_id' => null]
            ))->create();

        $this->data =  [
            [
                'type' => 'categories',
                'id' => $this->categories->last()->id,
            ]
        ];

        $this->route = route(
            'v1.admins.departments.categories.update',
            $this->department
        );
    }

    #[Test]
    public function admin_user_can_update_departments_categories_relationships(): void
    {
        // $this->withoutExceptionHandling();

        Passport::actingAs($this->admin, [], 'api');

        $response = $this->jsonApi()
            ->withData($this->data)
            ->patch($this->route)
            // ->dump()
            ->assertStatus(200);

        $this->assertDatabaseMissing('categories', [
            'id' => $this->categories->first()->id,
            'department_id' => $this->department->id,
        ]);

        $this->assertDatabaseHas('categories', [
            'id' => $this->categories->last()->id,
            'department_id' => $this->department->id,
        ]);
    }

    #[Test]
    public function auth_user_can_not_update_departments_categories_relationships(): void
    {
        // $this->withoutExceptionHandling();

        $user = User::factory()->create();

        Passport::actingAs($user, [], 'api');

        $response = $this->jsonApi()
            ->withData($this->data)
            ->patch($this->route)
            // ->dump()
            ->assertStatus(403);
    }

    #[Test]
    public function guest_user_can_not_update_departments_categories_relationships(): void
    {
        // $this->withoutExceptionHandling();

        $response = $this->jsonApi()
            ->withData($this->data)
            ->patch($this->route)
            // ->dump()
            ->assertStatus(401);
    }
}
