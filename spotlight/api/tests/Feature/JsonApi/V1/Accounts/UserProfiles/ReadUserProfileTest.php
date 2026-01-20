<?php

namespace Tests\Feature\JsonApi\V1\Accounts\UserProfiles;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Laravel\Passport\Passport;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class ReadUserProfileTest extends TestCase
{
    use RefreshDatabase;

    private string $route;

    private User $user;

    private array $structure;

    public function setUp(): void
    {
        parent::setUp();

        $this->user = User::factory()->hasProfile()->create();

        $profile = $this->user->profile;

        $this->route = route('v1.accounts.user-profiles.show', $profile);

        $this->structure = [
            'data' => [
                'type',
                'id',
                'attributes' => [],
                'links' => [
                    'self',
                ],
            ]
        ];
    }

    #[Test]
    public function auth_user_can_read_his_accounts_user_profile(): void
    {
        // $this->withoutExceptionHandling();

        Passport::actingAs($this->user, [], 'api');

        $response = $this->jsonApi()
            ->get($this->route)
            ->assertStatus(200);

        // $response->assertJsonStructure($this->structure);
    }

    #[Test]
    public function auth_user_can_not_read_other_accounts_user_profile(): void
    {
        Passport::actingAs(User::factory()->hasProfile()->create(), [], 'api');

        $response = $this->jsonApi()
            ->get($this->route)
            ->assertStatus(404);
    }

    #[Test]
    public function guest_can_not_read_any_accounts_user_profile(): void
    {
        $response = $this->jsonApi()
            ->get($this->route)
            ->assertStatus(401);
    }
}
