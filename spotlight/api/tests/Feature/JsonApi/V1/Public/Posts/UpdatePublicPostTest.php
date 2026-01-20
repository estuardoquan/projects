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

class UpdatePublicPostTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    private Post $post;

    private string $route;

    public function setUp(): void
    {
        parent::setUp();

        $this->user = User::factory()
            ->main_relationships()
            ->create();

        $this->post = $this->user->posts->first();

        $this->route = route('v1.public.posts.update', $this->post);
    }

    /**
     * IMPORTANT INFORMATION: Within this test we'll be validating some of the request rules again;
     * If no test is found please refer to the 'Create' test.
     */

    #[Test]
    public function auth_user_can_update_his_own_public_post(): void
    {
        // $this->withoutExceptionHandling();

        Passport::actingAs($this->user, [], 'api');

        $this->jsonApi()
            ->withData([
                'type' => 'posts',
                'id' => $this->post->id,
                'attributes' => [
                    'text' => $text = 'new text',
                ],
                'relationships' => [
                    'files' => ['data' => [
                        [
                            'type' => 'files',
                            'id' => $this->user->files->first()->id,
                        ]
                    ]]
                ]
            ])
            ->patch($this->route)
            ->assertStatus(200);

        $this->assertDatabaseHas('posts', [
            'id' => $this->post->id,
            'user_id' => $this->user->id,
            'text' => 'new text',
        ]);

        /**
         * Files relationship is ignored on update.
         */
        $this->assertDatabaseMissing('model_has_files', [
            'model_id' => $this->post->id,
        ]);
    }

    #[Test]
    public function auth_user_can_not_update_other_users_public_post(): void
    {
        // $this->withoutExceptionHandling();

        Passport::actingAs(User::factory()->create(), [], 'api');

        $this->jsonApi()
            ->withData([
                'type' => 'posts',
                'id' => $this->post->id,
                'attributes' => [
                    'text' => $text = 'new text',
                ],
            ])
            ->patch($this->route)
            ->assertStatus(403);
    }

    #[Test]
    public function guest_user_can_not_update_users_public_post(): void
    {
        // $this->withoutExceptionHandling();

        $this->jsonApi()
            ->withData([
                'type' => 'posts',
                'id' => $this->post->id,
                'attributes' => [
                    'text' => $text = 'new text',
                ],
            ])
            ->patch($this->route)
            ->assertStatus(401);
    }
}
