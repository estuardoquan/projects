<?php

namespace Tests\Feature\JsonApi\V1\Public\Posts;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Laravel\Passport\Passport;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class IndexPublicPostsTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    private string $route;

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

        $this->route = route('v1.public.posts.index');

        $this->structure = [
            'data' => [
                [
                    'type',
                    'id',
                    'attributes' => [],
                    'links' => [
                        'self',
                    ],
                ]
            ]
        ];
    }

    #[Test]
    public function auth_user_can_index_public_posts(): void
    {
        // $this->withoutExceptionHandling();

        $user = User::factory()
            ->main_relationships()
            ->create();

        $post = $user->posts->first();
        $file = $user->files->first();

        $post->files()->attach($file);

        Passport::actingAs($this->user, [], 'api');

        $response = $this->jsonApi()
            ->get($this->route)
	    ->dump()
            ->assertStatus(200)
            ->assertJsonCount(2, 'data');


        $response->assertJsonStructure($this->structure);
    }

    #[Test]
    public function guest_user_can_not_index_public_posts(): void
    {
        // $this->withoutExceptionHandling();

        $response = $this->jsonApi()
            ->includePaths('files')
            ->get($this->route)
            ->assertStatus(401);
    }
}
