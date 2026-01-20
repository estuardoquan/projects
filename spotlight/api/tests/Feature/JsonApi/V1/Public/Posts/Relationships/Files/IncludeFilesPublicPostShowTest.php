<?php

namespace Tests\Feature\JsonApi\V1\Public\Posts\Relationships\Files;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Laravel\Passport\Passport;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class IncludeFilesPublicPostShowTest extends TestCase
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


        $post = $this->user->posts->first();
        $file = $this->user->files->first();

        $post->files()->attach($file);

        $this->route = route('v1.public.posts.show', $post);

        $this->structure = [
            'data' => [
                'type',
                'id',
                'attributes' => [],
                'relationships' => [
                    'files' => [
                        'links' => [
                            'related',
                            'self'
                        ],
                        'data' => [
                            [
                                'type',
                                'id'
                            ]
                        ]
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
    public function auth_user_can_include_files_on_post_show_query(): void
    {
        // $this->withoutExceptionHandling();

        Passport::actingAs(User::factory()->create(), [], 'api');

        $response = $this->jsonApi()
            ->IncludePaths('files')
            ->get($this->route)
            ->assertStatus(200)
            ->assertJsonCount(1, 'data.relationships.files.data');

        $response->assertJsonStructure($this->structure);
    }

    #[Test]
    public function guest_user_can_not_include_files_on_post_show_query(): void
    {
        // $this->withoutExceptionHandling();

        $response = $this->jsonApi()
            ->IncludePaths('files')
            ->get($this->route)
            ->assertStatus(401);
    }
}
