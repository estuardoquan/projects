<?php

namespace Tests\Feature\JsonApi\V1\Shop\Users;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Collection;
use Laravel\Passport\Passport;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class ShowShopUsersTest extends TestCase
{
    use RefreshDatabase;

    private Collection $users;

    private string $route;

    public function setUp(): void
    {
        parent::setUp();

        $this->users = User::factory()
            ->count(2)
            ->create();

        $user = $this->users->first();

        $this->route = route('v1.shop.users.show', $user);
    }

    #[Test]
    public function auth_user_can_read_their_own_shop_user(): void
    {
        // $this->withoutExceptionHandling();

        $user = $this->users->first();

        Passport::actingAs($user, [], 'api');

        $response = $this->jsonApi()
            ->get($this->route)
            // ->dump()
            ->assertStatus(200);

        $response->assertJsonStructure(static::jsonApiStructureRelated());
    }

    #[Test]
    public function auth_user_can_read_their_own_shop_user_through_me_action(): void
    {
        // $this->withoutExceptionHandling();

        $user = $this->users->first();

        Passport::actingAs($user, [], 'api');

        $response = $this->jsonApi()
            ->get(route('v1.shop.users.whoami'))
            // ->dump()
            ->assertStatus(200);

        // $response->assertJsonStructure(static::jsonApiStructureRelated());
    }

    #[Test]
    public function auth_user_can_not_read_another_shop_user(): void
    {
        // $this->withoutExceptionHandling();

        $user = $this->users->last();

        Passport::actingAs($user, [], 'api');

        $response = $this->jsonApi()
            ->get($this->route)
            // ->dump()
            ->assertStatus(404);
    }

    #[Test]
    public function guest_user_cant_read_any_shop_user(): void
    {
        // $this->withoutExceptionHandling();

        $response = $this->jsonApi()
            ->get($this->route)
            // ->dump()
            ->assertStatus(401);
    }
}
