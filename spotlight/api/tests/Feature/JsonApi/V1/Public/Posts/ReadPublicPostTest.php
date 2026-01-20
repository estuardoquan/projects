<?php

namespace Tests\Feature\JsonApi\V1\Public\Posts;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Laravel\Passport\Passport;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class ReadPublicPostTest extends TestCase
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

        $this->route = route('v1.public.posts.show', $post);

        $this->structure = [
            'data' => $this->jsonapi_data_structure,
        ];
    }

    #[Test]
    public function auth_user_can_read_public_posts(): void
    {
        // $this->withoutExceptionHandling();

        Passport::actingAs(User::factory()->create(), [], 'api');

        $response = $this->jsonApi()
            ->get($this->route)
            ->assertStatus(200);

        $response->assertJsonStructure($this->structure);
    }

    #[Test]
    public function guest_user_can_not_index_public_posts(): void
    {
        // $this->withoutExceptionHandling();

        $response = $this->jsonApi()
            ->get($this->route)
            ->assertStatus(401);
    }
}
