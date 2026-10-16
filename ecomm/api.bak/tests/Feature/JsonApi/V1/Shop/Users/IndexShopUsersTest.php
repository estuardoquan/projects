<?php

namespace Tests\Feature\JsonApi\V1\Shop\Users;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Collection;
use Laravel\Passport\Passport;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class IndexShopUsersTest extends TestCase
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

        $this->route = route('v1.shop.users.index');
    }

    #[Test]
    public function auth_user_can_index_their_own_shop_user(): void
    {
        // $this->withoutExceptionHandling();

        $user = $this->users->first();

        Passport::actingAs($user, [], 'api');

        $response = $this->jsonApi()
            ->get($this->route)
            // ->dump()
            ->assertStatus(200)
            ->assertJsonCount(1, 'data');

        $response->assertJsonStructure(static::jsonApiStructureIndexRelated());
    }

    #[Test]
    public function guest_user_can_not_index_any_shop_user(): void
    {
        // $this->withoutExceptionHandling();

        $response = $this->jsonApi()
            ->get($this->route)
            // ->dump()
            ->assertStatus(401);
    }
}
