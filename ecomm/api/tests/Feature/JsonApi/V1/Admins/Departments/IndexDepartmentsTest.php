<?php

namespace Tests\Feature\JsonApi\V1\Admins\Departments;

use App\Models\Department;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Sequence;
use Illuminate\Support\Collection;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Passport\Passport;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class IndexDepartmentsTest extends TestCase
{
    use RefreshDatabase;

    private Collection $departments;

    private string $route;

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

        $this->route = route('v1.admins.departments.index');
    }

    #[Test]
    public function admin_user_can_index_any_departments(): void
    {
        // $this->withoutExceptionHandling();

        Passport::actingAs($this->admin, [], 'api');

        $response = $this->jsonApi()
            ->get($this->route)
            // ->dump()
            ->assertStatus(200)
            ->assertJsonCount(2, 'data');


        $response->assertJsonStructure(static::jsonApiStructureIndexRelated());
    }

    #[Test]
    public function auth_user_can_not_index_any_departments(): void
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
    public function guest_user_can_not_index_any_departments(): void
    {
        // $this->withoutExceptionHandling();

        $response = $this->jsonApi()
            ->get($this->route)
            // ->dump()
            ->assertStatus(401);
    }
}
