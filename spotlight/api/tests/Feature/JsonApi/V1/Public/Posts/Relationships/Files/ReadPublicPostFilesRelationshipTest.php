<?php

namespace Tests\Feature\JsonApi\V1\Public\Posts\Relationships\Files;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Laravel\Passport\Passport;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class ReadPublicPostFilesRelationshipTest extends TestCase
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

        $this->route = route('v1.public.posts.files.show', $post);

        $this->structure = [
            'data' => [
                [
                    'type',
                    'id'
                ]
            ],
        ];
    }

    #[Test]
    public function auth_user_can_read_files_relationship_on_public_post(): void
    {
        // $this->withoutExceptionHandling();

        Passport::actingAs(User::factory()->create(), [], 'api');

        $response = $this->jsonApi()
            ->get($this->route)
            ->assertStatus(200)
            ->assertJsonCount(1, 'data');

        $response->assertJsonStructure($this->structure);
    }

    #[Test]
    public function guest_user_can_not_read_files_relationship_on_public_post(): void
    {
        // $this->withoutExceptionHandling();

        $response = $this->jsonApi()
            ->get($this->route)
            ->assertStatus(401);
    }
}
