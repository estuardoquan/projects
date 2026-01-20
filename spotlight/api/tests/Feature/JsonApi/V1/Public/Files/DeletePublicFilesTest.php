<?php

namespace Tests\Feature\JsonApi\V1\Public\Files;

use App\Models\File;
use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Facades\Storage;
use Laravel\Passport\Passport;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class DeletePublicFilesTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    private Post $post;

    private File $file;

    private string $route;

    public function setUp(): void
    {
        parent::setUp();

        $this->user = User::factory()
            ->main_relationships()
            ->create();

        $this->post = $this->user->posts->first();

        $this->file = $this->user->files->first();


        $this->post->files()->attach($this->file);

        $this->route = route('v1.public.files.destroy', $this->file);
    }

    #[Test]
    public function auth_user_can_delete_his_own_public_files(): void
    {
        // $this->withoutExceptionHandling();
        Passport::actingAs($this->user, [], 'api');

        $this->jsonApi()
            ->delete($this->route)
            ->assertStatus(204);

        $this->assertDatabaseMissing('files', [
            'id' => $this->file->id,
            'client_original_name' => $this->file->client_original_name,
            'path' => $this->file->path,
        ]);

        $this->assertDatabaseMissing('model_has_files', [
            'file_id' => $this->file->id,
            'model_id' => $this->post->id,
            'model_type' => Post::class,
        ]);

        Storage::assertMissing($this->file->path);
    }

    #[Test]
    public function auth_user_can_not_delete_other_users_public_files(): void
    {
        // $this->withoutExceptionHandling();

        $user = User::factory()
            ->hasProfile()
            ->hasFiles(1)
            ->create();

        Passport::actingAs($user, [], 'api');

        $this->jsonApi()
            ->delete($this->route)
            ->assertStatus(403);
    }

    #[Test]
    public function guest_user_can_not_delete_users_public_files(): void
    {
        // $this->withoutExceptionHandling();

        $user = User::factory()
            ->hasProfile()
            ->hasFiles(1)
            ->create();

        $this->jsonApi()
            ->delete($this->route)
            ->assertStatus(401);
    }
}
