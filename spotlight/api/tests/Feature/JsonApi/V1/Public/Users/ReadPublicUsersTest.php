<?php

namespace Tests\Feature\JsonApi\V1\Public\Users;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Laravel\Passport\Passport;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class ReadPublicUsersTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    private string $route;

    private array $structure;

    public function setUp(): void
    {
        parent::setUp();

        $this->user = User::factory()->hasProfile()->create();

        $this->route = route('v1.public.users.show', $this->user->name);

        $this->structure = [
            'data' => [
                'type',
                'id',
                'attributes' => [
                    'profile' => [
                        'firstname',
                        'lastname',
                    ],
                ],
                'links' => [
                    'self',
                ],
            ]
        ];
    }

    #[Test]
    public function auth_user_can_index_public_users(): void
    {
        // $this->withoutExceptionHandling();

        Passport::actingAs($this->user, [], 'api');

        $response = $this->jsonApi()
            ->get($this->route)
            ->assertStatus(200);

        $response->assertJsonStructure($this->structure);
    }

    #[Test]
    public function guest_user_can_not_index_public_users(): void
    {
        // $this->withoutExceptionHandling();

        $response = $this->jsonApi()
            ->get($this->route)
            ->assertStatus(401);
    }
}
