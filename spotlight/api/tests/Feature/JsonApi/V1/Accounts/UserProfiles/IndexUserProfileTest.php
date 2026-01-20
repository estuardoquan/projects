<?php

namespace Tests\Feature\JsonApi\V1\Accounts\UserProfiles;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Laravel\Passport\Passport;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class IndexUserProfileTest extends TestCase
{
    use RefreshDatabase;

    private string $route;

    private array $structure;

    public function setUp(): void
    {
        parent::setUp();

        $this->route = route('v1.accounts.user-profiles.index');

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
    public function user_can_only_index_his_own_accounts_user_profile(): void
    {
        User::factory()->hasProfile()->create();

        $user = User::factory()->hasProfile()->create();

        Passport::actingAs($user, [], 'api');

        $response = $this->jsonApi()
            ->get($this->route)
            ->assertStatus(200)
            ->assertJsonCount(1, 'data');

        $response->assertJsonStructure($this->structure);
    }

    #[Test]
    public function guest_can_not_index_any_accounts_user_profile(): void
    {
        User::factory()->create();

        $response = $this->jsonApi()
            ->get($this->route)
            ->assertStatus(401);
    }
}
