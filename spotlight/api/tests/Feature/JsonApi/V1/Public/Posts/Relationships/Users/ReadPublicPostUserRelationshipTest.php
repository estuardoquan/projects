<?php

namespace Tests\Feature\JsonApi\V1\Public\Posts\Relationships\Users;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Laravel\Passport\Passport;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class ReadPublicPostUserRelationshipTest extends TestCase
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

        $this->route = route('v1.public.posts.user.show', $this->user->posts->first());

        $this->structure = [
            'data' => [
                'type',
                'id'
            ]
        ];
    }

    #[Test]
    public function auth_user_can_read_user_relationship_on_public_post(): void
    {
        // $this->withoutExceptionHandling();

        Passport::actingAs(User::factory()->create(), [], 'api');

        $response = $this->jsonApi()
            ->get($this->route)
            ->assertStatus(200);

        $response->assertJsonStructure($this->structure);
    }

    #[Test]
    public function guest_user_can_not_read_user_relationship_on_public_post(): void
    {
        // $this->withoutExceptionHandling();

        $response = $this->jsonApi()
            ->get($this->route)
            ->assertStatus(401);
    }
}
