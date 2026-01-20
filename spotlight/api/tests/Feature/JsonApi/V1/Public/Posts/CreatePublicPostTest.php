<?php

namespace Tests\Feature\JsonApi\V1\Public\Posts;

use App\Models\File;
use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Laravel\Passport\Passport;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class CreatePublicPostTest extends TestCase
{
    use RefreshDatabase;

    private string $route;

    private User $user;

    public function setUp(): void
    {
        parent::setUp();

        $this->user = User::factory()
            ->hasFiles(1)
            ->create();

        $this->route = route('v1.public.posts.store');
    }

    /** 
     * IMPORTANT INFORMATION: User Factory creates a HASH of 'password' string;
     * The hashed string is the actual password and not the string 'password';
     * this ensures that the password used throughout the test contains:
     *  - at least 8 char
     *  - upper/lowercase letters
     *  - special characters
     *  Please refer to the password tests section for information on what is a valid password.
     */

    public function public_post_json_data(Post $post): array
    {
        return [
            'type' => 'posts',
            'attributes' => [
                'text' => $post->text,
            ],
        ];
    }

    #[Test]
    public function user_can_create_public_post(): void
    {
        // $this->withoutExceptionHandling();

        Passport::actingAs($this->user, [], 'api');

        $post = Post::factory()->make();

        $data = $this->public_post_json_data($post);

        $files = $this->user->files;

        $data['relationships'] = [
            'files' => [
                'data' => $files->map(function (File $file) {
                    return [
                        'type' => 'files',
                        'id' => $file->id,
                    ];
                })->all(),
            ],
        ];

        $response = $this->jsonApi()
            ->withData($data)
            ->post($this->route)
            ->assertStatus(201);

        $this->assertDatabaseHas('posts', [
            'id' => $post_id = $response->json('data.id'),
            'user_id' => $this->user->id,
            'text' => $post->text,
        ]);

        $this->assertDatabaseHas('model_has_files', [
            'model_id' => $post_id,
            'model_type' => Post::class,
            'file_id' => $files->first()->id,
        ]);
    }

    #[Test]
    public function guest_user_can_not_create_public_post(): void
    {
        // $this->withoutExceptionHandling();

        $post = Post::factory()->make();

        $response = $this->jsonApi()
            ->withData($this->public_post_json_data($post))
            ->post($this->route)

            ->assertStatus(401);
    }
}
