<?php

namespace Tests\Feature\JsonApi\V1\Public\Files;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Laravel\Passport\Passport;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class IndexPublicFilesTest extends TestCase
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


        $this->route = route('v1.public.files.index');

        $this->structure = [
            'data' => [
                [
                    'type',
                    'id',
                    'attributes' => [],
                    'links' => [
                        'self',
                    ],
                ]
            ]
        ];
    }

    #[Test]
    public function auth_user_can_index_his_own_public_files(): void
    {
        // $this->withoutExceptionHandling();

        User::factory()
            ->hasProfile()
            ->hasFiles(1)
            ->create();

        Passport::actingAs($this->user, [], 'api');

        $response = $this->jsonApi()
            ->get($this->route)
            ->assertStatus(200)
            ->assertJsonCount(1, 'data');


        $response->assertJsonStructure($this->structure);
    }

    #[Test]
    public function guest_user_can_not_index_public_files(): void
    {
        // $this->withoutExceptionHandling();

        $response = $this->jsonApi()
            ->get($this->route)
            ->assertStatus(401);
    }
}
