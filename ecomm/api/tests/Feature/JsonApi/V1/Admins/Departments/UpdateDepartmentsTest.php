<?php

namespace Tests\Feature\JsonApi\V1\Admins\Departments;

use App\Models\Department;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Passport\Passport;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class UpdateDepartmentsTest extends TestCase
{
    use RefreshDatabase;

    private string $route;

    private array $attributes;

    private Department $department;

    public function setUp(): void
    {
        parent::setUp();

        $this->attributes = [
            'active',
            'name',
            'description',
            'slug',
        ];

        $this->department = Department::factory()->create();


        $this->route = route('v1.admins.departments.update', $this->department);
    }

    #[Test]
    public function admin_user_can_update_departments_active(): void
    {
        // $this->withExceptionHandling();

        $attribute = 'active';

        $this->department->{$attribute} = false;

        $data = $this->jsonApiData([$attribute], $this->department);

        Passport::actingAs($this->admin, [], 'api');

        $response = $this->jsonApi()
            ->withData($data)
            ->patch($this->route)
            // ->dump()
            ->assertStatus(200);

        $response->assertJsonStructure(static::jsonApiStructureRelated());

        $this->assertDatabaseHas('departments', [
            'id' => $this->department->id,
            $attribute => $this->department->{$attribute},
        ]);
    }

    #[Test]
    public function admin_user_can_update_departments_name(): void
    {
        // $this->withExceptionHandling();

        $attribute = 'name';

        $this->department->{$attribute} = 'string';

        $data = $this->jsonApiData([$attribute], $this->department);

        Passport::actingAs($this->admin, [], 'api');

        $response = $this->jsonApi()
            ->withData($data)
            ->patch($this->route)
            // ->dump()
            ->assertStatus(200);

        $response->assertJsonStructure(static::jsonApiStructureRelated());

        $this->assertDatabaseHas('departments', [
            'id' => $this->department->id,
            $attribute => $this->department->{$attribute},
        ]);
    }

    #[Test]
    public function admin_user_can_update_departments_description(): void
    {
        // $this->withExceptionHandling();

        $attribute = 'description';

        $this->department->{$attribute} = 'string';

        $data = $this->jsonApiData([$attribute], $this->department);

        Passport::actingAs($this->admin, [], 'api');

        $response = $this->jsonApi()
            ->withData($data)
            ->patch($this->route)
            // ->dump()
            ->assertStatus(200);

        $response->assertJsonStructure(static::jsonApiStructureRelated());

        $this->assertDatabaseHas('departments', [
            'id' => $this->department->id,
            $attribute => $this->department->{$attribute},
        ]);
    }

    #[Test]
    public function admin_user_can_update_departments_slug(): void
    {
        // $this->withExceptionHandling();

        $attribute = 'slug';

        $this->department->{$attribute} = 'unique-slug';

        $data = $this->jsonApiData([$attribute], $this->department);

        Passport::actingAs($this->admin, [], 'api');

        $response = $this->jsonApi()
            ->withData($data)
            ->patch($this->route)
            // ->dump()
            ->assertStatus(200);

        $response->assertJsonStructure(static::jsonApiStructureRelated());

        $this->assertDatabaseHas('departments', [
            'id' => $this->department->id,
            $attribute => $this->department->{$attribute},
        ]);
    }


    #[Test]
    public function admin_user_can_not_update_departments_products(): void
    {
        // $this->withExceptionHandling();

        $product = Product::factory()->create();

        $related = [
            'products' => [$product->id],
        ];

        $data = $this->jsonApiDataWithRelationships($related, $this->attributes, $this->department);

        Passport::actingAs($this->admin, [], 'api');

        $response = $this->jsonApi()
            ->withData($data)
            ->patch($this->route)
            // ->dump()
            ->assertStatus(200);

        $response->assertJsonStructure(static::jsonApiStructureRelated());

        $this->assertDatabaseMissing('products', [
            'id' => $product->id,
            'department_id' => $this->department->id,
        ]);
    }

    #[Test]
    public function auth_user_can_not_update_departments(): void
    {
        // $this->withExceptionHandling();

        $this->department->name = 'string';

        $user = User::factory()->create();

        $data = $this->jsonApiData($this->attributes, $this->department);

        Passport::actingAs($user, [], 'api');

        $response = $this->jsonApi()
            ->withData($data)
            ->patch($this->route)
            // ->dump()
            ->assertStatus(403);
    }

    #[Test]
    public function guest_user_can_not_update_departments(): void
    {
        // $this->withExceptionHandling();

        $this->department->name = 'string';

        $data = $this->jsonApiData($this->attributes, $this->department);

        $response = $this->jsonApi()
            ->withData($data)
            ->patch($this->route)
            // ->dump()
            ->assertStatus(401);
    }
}
