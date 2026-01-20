<?php

namespace Tests\Feature\JsonApi\V1\Public\Posts\Relationships\Users;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Laravel\Passport\Passport;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class IncludeUserPublicPostIndexTest extends TestCase
{
    use RefreshDatabase;

    private string $route;

    private User $user;

    private array $structure;

    public function setUp(): void
    {
        parent::setUp();


        $this->user = User::factory()
            ->main_relationships()
            ->create();

        $this->route = route('v1.public.posts.index');

        $this->structure = [
            'data' => [
                [
                    'type',
                    'id',
                    'attributes' => [],
                    'relationships' => [
                        'user' => [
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
    public function auth_user_can_include_user_on_post_index_query(): void
    {
        // $this->withoutExceptionHandling();

        Passport::actingAs(User::factory()->create(), [], 'api');

        $response = $this->jsonApi()
            ->IncludePaths('user')
            ->get($this->route)
            ->assertStatus(200)
            ->assertJsonCount(1, 'data');

        $response->assertJsonStructure($this->structure);
    }

    #[Test]
    public function guest_user_can_not_include_user_on_post_index_query(): void
    {
        // $this->withoutExceptionHandling();

        $response = $this->jsonApi()
            ->IncludePaths('user')
            ->get($this->route)
            ->assertStatus(401);
    }
}
