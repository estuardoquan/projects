<?php

namespace Tests\Feature\JsonApi\V1\Admins\Plus;

use App\Models\Plu;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Passport\Passport;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class IndexPlusTest extends TestCase
{
    use RefreshDatabase;

    private Plu $plus;

    private string $route;

    public function setUp(): void
    {
        parent::setUp();

        $this->plus = Plu::factory()
            ->create();

        $this->route = route('v1.admins.plus.index');
    }

    #[Test]
    public function admin_user_can_index_plus(): void
    {
        // $this->withoutExceptionHandling();

        Passport::actingAs($this->admin, [], 'api');

        $response = $this->jsonApi()
            ->get($this->route)
            // ->dump()
            ->assertStatus(200)
            ->assertJsonCount(1, 'data');

        $response->assertJsonStructure(static::jsonApiStructureIndex());
    }

    #[Test]
    public function auth_user_can_not_index_any_plus(): void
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
    public function guest_user_can_not_index_any_plus(): void
    {
        // $this->withoutExceptionHandling();

        $response = $this->jsonApi()
            ->get($this->route)
            // ->dump()
            ->assertStatus(401);
    }
}
