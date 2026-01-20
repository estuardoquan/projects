<?php

namespace Tests\Feature\JsonApi\V1\Accounts\Users;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Laravel\Passport\Passport;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class DeleteUserTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    private string $route;

    public function setUp(): void
    {
        parent::setUp();

        $this->user = User::factory()->create();

        $this->route = route('v1.accounts.users.destroy', $this->user);
    }

    #[Test]
    public function user_can_delete_his_own_user_account(): void
    {
        // $this->withoutExceptionHandling();
        Passport::actingAs($this->user, [], 'api');

        $this->jsonApi()
            ->delete($this->route)
            ->assertStatus(204);

        $this->assertDatabaseMissing('users', [
            'id' => $this->user->id,
            'name' => $this->user->name,
            'email' => $this->user->email,
        ]);
    }

    #[Test]
    public function user_can_not_delete_another_user_account(): void
    {
        // $this->withoutExceptionHandling();
        Passport::actingAs(User::factory()->create(), [], 'api');

        $this->jsonApi()
            ->delete($this->route)
            ->assertStatus(404);
    }

    #[Test]
    public function guest_can_not_delete_user_account(): void
    {
        // $this->withoutExceptionHandling();
        $this->jsonApi()
            ->delete($this->route)
            ->assertStatus(401);
    }
}
