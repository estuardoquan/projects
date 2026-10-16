<?php

namespace Tests\Feature\JsonApi\V1\Admins\Roles;

use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Laravel\Passport\Passport;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class StoreShopRoleTest extends TestCase
{

    use RefreshDatabase;

    private string $route;

    public function setUp(): void
    {
        parent::setUp();

        $this->route = route('v1.admins.roles.store');
    }

    #[Test]
    public function admin_user_can_store_shop_role(): void
    {
        // $this->withoutExceptionHandling();

        $role = Role::factory()
            ->make([
                'guard_name' => 'api'
            ]);

        $data = $this->jsonApiData(
            ['name', 'guard_name'],
            $role
        );

        Passport::actingAs($this->admin, [], 'api');

        $response = $this->jsonApi()
            ->withData($data)
            ->post($this->route)
            // ->dump()
            ->assertStatus(201);
    }
}
