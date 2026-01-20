<?php

namespace Tests\Feature\JsonApi\V1\Public\Files;

use App\Models\File;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Laravel\Passport\Passport;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class ReadPublicFilesTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    private string $route;

    private array $structure;

    public function setUp(): void
    {
        parent::setUp();

        $this->user = User::factory()
            ->hasProfile()
            ->hasFiles(1)
            ->create();

        $this->route = route('v1.public.files.show', $this->user->files->first());

        $this->structure = [
            'data' => [
                'type',
                'id',
                'attributes' => [],
                'links' => [
                    'self',
                ],
            ]
        ];
    }

    #[Test]
    public function auth_user_can_read_public_files(): void
    {
        // $this->withoutExceptionHandling();

        Passport::actingAs($this->user, [], 'api');

        $response = $this->jsonApi()
            ->get($this->route)
            ->assertStatus(200);

        $response->assertJsonStructure($this->structure);
    }

    #[Test]
    public function guest_user_can_not_read_public_files(): void
    {
        // $this->withoutExceptionHandling();

        $response = $this->jsonApi()
            ->get($this->route)
            ->assertStatus(401);
    }
}
