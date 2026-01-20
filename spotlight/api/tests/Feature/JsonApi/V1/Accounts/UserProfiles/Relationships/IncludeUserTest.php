<?php

namespace Tests\Feature\JsonApi\V1\Accounts\UserProfiles\Relationships;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Laravel\Passport\Passport;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class IncludeUserTest extends TestCase
{
    use RefreshDatabase;

    private array $structure;

    public function setUp(): void
    {
        parent::setUp();

        $this->structure = [
            'data' => [
                [
                    'type',
                    'id',
                    'attributes' => [
                        'created_at',
                        'updated_at'
                    ],
                    'links' => [
                        'self',
                    ],
                ]
            ]
        ];
    }

    #[Test]
    public function auth_user_can_include_user_on_accounts_user_profile_index(): void
    {
        // User::factory()->hasProfile()->create();

        $users = User::factory()->hasProfile()->count(2)->create();

        $route = route('v1.accounts.user-profiles.index');

        Passport::actingAs($users->first(), [], 'api');

        $response = $this->jsonApi()
            ->includePaths('user')
            ->get($route)
            ->assertStatus(200)
            ->assertJsonCount(1, 'data');

        $response->assertJsonStructure($this->structure);
    }

    #[Test]
    public function auth_user_can_include_user_on_accounts_user_profile_show(): void
    {
        // User::factory()->hasProfile()->create();

        $user = User::factory()->hasProfile()->create();

        $route = route('v1.accounts.user-profiles.show', $user->profile);

        Passport::actingAs($user, [], 'api');

        $response = $this->jsonApi()
            ->includePaths('user')
            ->get($route)
            ->assertStatus(200);

        // $response->assertJsonStructure($this->structure);
    }
}
