<?php

namespace Tests\Feature\JsonApi\V1\Public\Posts\Relationships\Files;

use App\Models\File;
use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Laravel\Passport\Passport;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class AttachPublicPostFilesTest extends TestCase
{
    use RefreshDatabase;

    private string $route;

    private User $user;

    private Post $post;

    private array $structure;

    public function setUp(): void
    {
        parent::setUp();


        $this->user = User::factory()
            ->main_relationships()
            ->create();

        $this->post = $this->user->posts->first();

        $this->route = route('v1.public.posts.files.attach', $this->post);

        $this->structure = [
            'data' => [
                $this->jsonapi_data_structure
            ],
        ];
    }

    #[Test]
    public function auth_user_can_attach_their_own_files_on_their_own_public_post(): void
    {
        // $this->withoutExceptionHandling();

        Passport::actingAs($this->user, [], 'api');

        $data = $this->user->files
            ->map(function (File $f) use (&$file_id) {
                return [
                    'type' => 'files',
                    'id' => $file_id = $f->id,
                ];
            });

        $response = $this->jsonApi()
            ->withData($data->all())
            ->post($this->route)
            ->assertStatus(204);

        $this->assertDatabaseHas('model_has_files', [
            'model_type' => Post::class,
            'model_id' => $this->post->id,
            'file_id' => $file_id,
        ]);
    }

    #[Test]
    public function guest_user_can_not_read_files_on_public_post(): void
    {
        // $this->withoutExceptionHandling();

        $response = $this->jsonApi()
            ->get($this->route)
            ->assertStatus(401);
    }
}
