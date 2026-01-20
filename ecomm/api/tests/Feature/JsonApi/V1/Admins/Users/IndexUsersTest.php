<?php

namespace Tests\Feature\JsonApi\V1\Admins\Users;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Collection;
use Laravel\Passport\Passport;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class IndexUsersTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    private string $route;

    public function setUp(): void
    {
        parent::setUp();

        $this->user = User::factory()
            ->create();

        $address = $this->user->addresses->first();

        $this->route = route('v1.admins.users.index');
    }

    #[Test]
    public function admin_user_can_index_any_user(): void
    {
        // $this->withoutExceptionHandling();

        Passport::actingAs($this->admin, [], 'api');

        $response = $this->jsonApi()
            ->get($this->route)
            // ->dump()
            ->assertStatus(200)
            ->assertJsonCount(2, 'data');

        $response->assertJsonStructure(
            static::jsonApiStructureIndexRelated()
        );
    }

    #[Test]
    public function auth_user_can_not_index_any_user(): void
    {
        // $this->withoutExceptionHandling();

        Passport::actingAs($this->user, [], 'api');

        $response = $this->jsonApi()
            ->get($this->route)
            // ->dump()
            ->assertStatus(403);
    }

    #[Test]
    public function guest_user_can_not_not_index_any_user(): void
    {
        // $this->withoutExceptionHandling();

        $response = $this->jsonApi()
            ->get($this->route)
            // ->dump()
            ->assertStatus(401);
    }
}
