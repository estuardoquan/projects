<?php

namespace Tests\Feature\JsonApi\V1\Accounts\Users;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Laravel\Passport\Passport;
use LaravelJsonApi\Core\Query\IncludePaths;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class IndexUserTest extends TestCase
{
    use RefreshDatabase;

    private string $route;

    private array $structure;

    public function setUp(): void
    {
        parent::setUp();

        $this->route = route('v1.accounts.users.index');

        $this->structure = [
            'data' => [
                [
                    'type',
                    'id',
                    'attributes' => [
                        'name',
                        'email',
                        'created_at',
                        'updated_at'
                    ],
                    'links' => [
                        'self',
                    ],
                ]
            ]
        ];
    }

    #[Test]
    public function user_can_only_index_his_own_user_account(): void
    {
        // $this->withoutExceptionHandling();
        User::factory()->hasProfile()->create();
        $user = User::factory()->hasProfile()->create();

        Passport::actingAs($user, [], 'api');

        $response = $this->jsonApi()
            ->IncludePaths('profile')
            ->get($this->route)
            ->assertStatus(200)
            ->assertJsonCount(1, 'data');

        $response->assertJsonStructure($this->structure);
    }

    #[Test]
    public function guest_can_not_index_any_user_account(): void
    {
        // $this->withoutExceptionHandling();
        User::factory()->create();

        $response = $this->jsonApi()
            ->get($this->route)
            ->assertStatus(401);
    }
}
