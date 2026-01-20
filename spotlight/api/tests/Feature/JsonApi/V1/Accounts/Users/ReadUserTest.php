<?php

namespace Tests\Feature\JsonApi\V1\Accounts\Users;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Laravel\Passport\Passport;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class ReadUserTest extends TestCase
{
    use RefreshDatabase;

    private string $route;

    private User $user;

    private array $structure;

    public function setUp(): void
    {
        parent::setUp();

        $this->user = User::factory()->hasProfile()->create();

        $this->route = route('v1.accounts.users.show', $this->user);

        $this->structure = [
            'data' => [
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
        ];
    }

    #[Test]
    public function user_can_read_his_own_user_account(): void
    {
        Passport::actingAs($this->user, [], 'api');

        $response = $this->jsonApi()
            ->includePaths('profile')
            ->get($this->route)
            ->assertStatus(200);

        $response->assertJsonStructure($this->structure);
    }

    #[Test]
    public function user_can_not_read_other_user_account(): void
    {
        Passport::actingAs(User::factory()->create(), [], 'api');

        $response = $this->jsonApi()
            ->get($this->route)
            ->assertStatus(404);
    }

    #[Test]
    public function guest_can_not_read_any_user_account(): void
    {
        $response = $this->jsonApi()
            ->get($this->route)
            ->assertStatus(401);
    }
}
