<?php

namespace Tests\Feature\JsonApi\V1\Public\Posts;

use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Laravel\Passport\Passport;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class DeletePublicPostTest extends TestCase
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
        $file = $this->user->files->first();

        $this->post->files()->attach($file);

        $this->route = route('v1.public.posts.destroy', $this->post);
    }

    #[Test]
    public function auth_user_can_delete_his_own_public_posts(): void
    {
        // $this->withoutExceptionHandling();
        Passport::actingAs($this->user, [], 'api');

        $this->jsonApi()
            ->delete($this->route)
            ->assertStatus(204);

        $this->assertDatabaseMissing('posts', [
            'user_id' => $this->user->id,
            'text' => $this->post->text,
        ]);

        $this->assertDatabaseMissing('model_has_files', [
            'model_type' => Post::class,
            'model_id' => $this->post->id,
        ]);
    }

    #[Test]
    public function auth_user_can_not_delete_another_users_public_post(): void
    {
        // $this->withoutExceptionHandling();
        Passport::actingAs(User::factory()->create(), [], 'api');

        $this->jsonApi()
            ->delete($this->route)
            ->assertStatus(403);
    }

    #[Test]
    public function guest_can_not_delete_public_post(): void
    {
        // $this->withoutExceptionHandling();

        $this->jsonApi()
            ->delete($this->route)
            ->assertStatus(401);
    }
}
