<?php

namespace Tests\Feature\JsonApi\V1\Accounts\Users\Relationships;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Laravel\Passport\Passport;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class IncludeProfileTest extends TestCase
{
    use RefreshDatabase;

    private string $route;

    private array $structure;

    public function setUp(): void
    {
        parent::setUp();

        $this->route = route('v1.accounts.users.index');

        $this->structure = [
            'data' => [
                [
                    'type',
                    'id',
                    'attributes' => [],
                    'relationships' => [
                        'profile' => [
                            'links' => [
                                'related',
                                'self'
                            ],
                            'data' => [
                                'type',
                                'id'
                            ]
                        ],
                    ],
                ],
            ],
            'included' => [
                [
                    'type',
                    'id',
                    'attributes' => [],
                    'links',
                ]
            ]
        ];
    }

    #[Test]
    public function auth_user_can_include_profile_on_accounts_user_index_query(): void
    {
        // $this->withoutExceptionHandling();
        User::factory()->hasProfile()->create();
        $user = User::factory()->hasProfile()->create();

        Passport::actingAs($user, [], 'api');

        $response = $this->jsonApi()
            ->IncludePaths('profile')
            ->get($this->route)
            ->assertStatus(200)
            ->assertJsonCount(1, 'data');

        $response->assertJsonStructure($this->structure);
    }
}
