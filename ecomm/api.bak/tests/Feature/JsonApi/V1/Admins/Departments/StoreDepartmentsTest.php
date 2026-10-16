<?php

namespace Tests\Feature\JsonApi\V1\Admins\Departments;

use App\Models\Department;
use App\Models\Category;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Passport\Passport;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class StoreDepartmentsTest extends TestCase
{
    use RefreshDatabase;

    private string $route;

    private array $attributes;

    public function setUp(): void
    {
        parent::setUp();

        $this->attributes = [
            'active',
            'name',
            'description',
            'slug',
        ];


        $this->route = route('v1.admins.departments.store');
    }

    #[Test]
    public function admin_user_can_store_departments(): void
    {
        // $this->withExceptionHandling();

        $department = Department::factory()
            ->make();

        $category = Category::factory()
            ->create();

        $related = [
            'categories' => [
                $category->id
            ]
        ];

        $data = $this->jsonApiDataWithRelationships($related, $this->attributes, $department);
        // $data = $this->jsonApiData($this->attributes, $department);

        Passport::actingAs($this->admin, [], 'api');

        $response = $this->jsonApi()
            ->withData($data)
            ->post($this->route)
            // ->dump()
            ->assertStatus(201);

        $response->assertJsonStructure(static::jsonApiStructureRelated());

        $id = $response->json('data.id');

        $this->assertDatabaseHas('departments', [
            'id' => $id,
        ]);

        $this->assertDatabaseHas('categories', [
            'id' => $category->id,
            'department_id' => $id,
        ]);
    }

    #[Test]
    public function departments_active_is_required(): void
    {
        // $this->withExceptionHandling();

        $department = Department::factory()
            ->make([
                'active' => null,
            ]);

        $data = $this->jsonApiData($this->attributes, $department);

        Passport::actingAs($this->admin, [], 'api');

        $response = $this->jsonApi()
            ->withData($data)
            ->post($this->route)
            // ->dump()
            ->assertStatus(422);
    }

    #[Test]
    public function departments_active_is_json_api_boolean(): void
    {
        // $this->withExceptionHandling();

        $department = Department::factory()
            ->make();

        $data = $this->jsonApiData($this->attributes, $department);

        $data['attributes']['active'] = '1';

        Passport::actingAs($this->admin, [], 'api');

        $response = $this->jsonApi()
            ->withData($data)
            ->post($this->route)
            // ->dump()
            ->assertStatus(422);
    }

    #[Test]
    public function departments_name_is_required(): void
    {
        // $this->withExceptionHandling();

        $department = Department::factory()
            ->make([
                'name' => null
            ]);

        $data = $this->jsonApiData($this->attributes, $department);

        Passport::actingAs($this->admin, [], 'api');

        $response = $this->jsonApi()
            ->withData($data)
            ->post($this->route)
            // ->dump()
            ->assertStatus(422);
    }

    #[Test]
    public function departments_description_is_nullable_if_not_present(): void
    {
        // $this->withExceptionHandling();

        $department = Department::factory()
            ->make();


        $data = $this->jsonApiData($this->attributes, $department);

        unset($data['attributes']['description']);

        Passport::actingAs($this->admin, [], 'api');

        $response = $this->jsonApi()
            ->withData($data)
            ->post($this->route)
            // ->dump()
            ->assertStatus(201);

        $response->assertJsonStructure(static::jsonApiStructureRelated());
    }

    #[Test]
    public function departments_description_is_string_if_present(): void
    {
        // $this->withExceptionHandling();

        $department = Department::factory()
            ->make([
                'description' => null
            ]);


        $data = $this->jsonApiData($this->attributes, $department);

        Passport::actingAs($this->admin, [], 'api');

        $response = $this->jsonApi()
            ->withData($data)
            ->post($this->route)
            // ->dump()
            ->assertStatus(422);
    }

    #[Test]
    public function departments_slug_is_required(): void
    {
        // $this->withExceptionHandling();

        $department = Department::factory()
            ->make([
                'slug' => null
            ]);

        $data = $this->jsonApiData($this->attributes, $department);

        Passport::actingAs($this->admin, [], 'api');

        $response = $this->jsonApi()
            ->withData($data)
            ->post($this->route)
            // ->dump()
            ->assertStatus(422);
    }

    #[Test]
    public function departments_slug_is_unique(): void
    {
        // $this->withExceptionHandling();
        Department::factory()->create([
            'slug' => 'unique-slug',
        ]);

        $department = Department::factory()
            ->make([
                'slug' => 'unique-slug',
            ]);

        $data = $this->jsonApiData($this->attributes, $department);

        Passport::actingAs($this->admin, [], 'api');

        $response = $this->jsonApi()
            ->withData($data)
            ->post($this->route)
            // ->dump()
            ->assertStatus(422);
    }

    #[Test]
    public function auth_user_can_not_store_departments(): void
    {
        // $this->withExceptionHandling();

        $department = Department::factory()
            ->make();

        $data = $this->jsonApiData($this->attributes, $department);

        $user = User::factory()->create();

        Passport::actingAs($user, [], 'api');

        $response = $this->jsonApi()
            ->withData($data)
            ->post($this->route)
            // ->dump()
            ->assertStatus(403);
    }

    #[Test]
    public function guest_user_can_not_store_departments(): void
    {
        // $this->withExceptionHandling();

        $department = Department::factory()
            ->make();

        $data = $this->jsonApiData($this->attributes, $department);

        $response = $this->jsonApi()
            ->withData($data)
            ->post($this->route)
            // ->dump()
            ->assertStatus(401);
    }
}
