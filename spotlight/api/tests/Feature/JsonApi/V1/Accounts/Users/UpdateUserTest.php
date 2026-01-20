<?php

namespace Tests\Feature\JsonApi\V1\Accounts\Users;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Laravel\Passport\Passport;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class UpdateUserTest extends TestCase
{
    use RefreshDatabase;

    protected User $user;

    protected string $route;

    public function setUp(): void
    {
        parent::setUp();

        $this->user = User::factory()->create();

        $this->route = route('v1.accounts.users.update', $this->user);
    }

    /**
     * IMPORTANT INFORMATION: Within this test we'll be validating some of the request rules again;
     * If no test is found please refer to the 'Create' test.
     */

    #[Test]
    public function user_can_update_his_own_user_account(): void
    {
        // $this->withoutExceptionHandling();
        Passport::actingAs($this->user, [], 'api');

        $this->jsonApi()
            ->withData([
                'type' => 'users',
                'id' => $this->user->id,
                'attributes' => [
                    'name' => $name = 'username',
                    'email' => $email = 'test@example.com',
                    'password' => $password = 'secret_Password1',
                    'password_confirmation' => $password,
                ],
            ])
            ->patch($this->route)
            ->assertStatus(200);

        $this->assertDatabaseMissing('users', [
            'name' => $this->user->name,
            'email' => $this->user->email,
        ]);

        $this->assertDatabaseHas('users', [
            'name' => $name,
            'email' => $email,
        ]);

        $this->assertTrue(password_verify($password, $this->user->fresh()->password));
    }

    #[Test]
    public function user_account_unique_fields_are_ignored_if_they_belong_to_user(): void
    {
        // $this->withoutExceptionHandling();
        Passport::actingAs($this->user, [], 'api');

        $this->jsonApi()
            ->withData([
                'type' => 'users',
                'id' => $this->user->id,
                'attributes' => [
                    'name' =>  $this->user->name,
                    'email' => $this->user->email,
                ],
            ])
            ->patch($this->route)
            ->assertStatus(200);
    }

    #[Test]
    public function user_can_update_his_own_user_account_name(): void
    {
        // $this->withoutExceptionHandling();
        Passport::actingAs($this->user, [], 'api');

        $this->jsonApi()
            ->withData([
                'type' => 'users',
                'id' => $this->user->id,
                'attributes' => [
                    'name' => $name = 'username',
                ],
            ])
            ->patch($this->route)
            ->assertStatus(200);

        $this->assertDatabaseMissing('users', [
            'name' => $this->user->name,
        ]);

        $this->assertDatabaseHas('users', [
            'name' => $name,
        ]);
    }

    #[Test]
    public function user_account_name_is_unique_on_update(): void
    {
        // $this->withoutExceptionHandling();
        User::factory()->create([
            'name' => 'username'
        ]);

        Passport::actingAs($this->user, [], 'api');

        $this->jsonApi()
            ->withData([
                'type' => 'users',
                'id' => $this->user->id,
                'attributes' => [
                    $attribute = 'name' => 'username',
                ],
            ])
            ->patch($this->route)
            ->assertStatus(422, [
                'source' => [
                    'pointer' => "/data/attributes/{$attribute}"
                ]
            ]);
    }

    #[Test]
    public function user_can_update_his_own_user_account_email(): void
    {
        // $this->withoutExceptionHandling();
        Passport::actingAs($this->user, [], 'api');

        $this->jsonApi()
            ->withData([
                'type' => 'users',
                'id' => $this->user->id,
                'attributes' => [
                    'email' => $email = 'test@example.com',
                ],
            ])
            ->patch($this->route)
            ->assertStatus(200);

        $this->assertDatabaseMissing('users', [
            'email' => $this->user->email,
        ]);

        $this->assertDatabaseHas('users', [
            'email' => $email,
        ]);
    }

    #[Test]
    public function user_account_email_is_unique_on_update(): void
    {
        // $this->withoutExceptionHandling();
        User::factory()->create([
            'email' => 'test@example.com'
        ]);

        Passport::actingAs($this->user, [], 'api');

        $this->jsonApi()
            ->withData([
                'type' => 'users',
                'id' => $this->user->id,
                'attributes' => [
                    $attribute = 'email' => 'test@example.com',
                ],
            ])
            ->patch($this->route)
            ->assertStatus(422, [
                'source' => [
                    'pointer' => "/data/attributes/{$attribute}"
                ]
            ]);
    }

    #[Test]
    public function user_can_update_his_own_user_account_password(): void
    {
        // $this->withoutExceptionHandling();
        Passport::actingAs($this->user, [], 'api');

        $this->jsonApi()
            ->withData([
                'type' => 'users',
                'id' => $this->user->id,
                'attributes' => [
                    'password' => $password = 'secret_Password1',
                    'password_confirmation' => $password,
                ],
            ])
            ->patch($this->route)
            ->assertStatus(200);

        $this->assertTrue(password_verify($password, $this->user->fresh()->password));
    }

    #[Test]
    public function user_account_password_confirmation_is_required_on_update(): void
    {
        // $this->withoutExceptionHandling();
        Passport::actingAs($this->user, [], 'api');

        $this->jsonApi()
            ->withData([
                'type' => 'users',
                'id' => $this->user->id,
                'attributes' => [
                    'password' => 'secret_Password1',
                ],
            ])
            ->patch($this->route)
            ->assertStatus(422);
    }

    #[Test]
    public function user_account_password_confirmation_must_match_password_on_update(): void
    {
        // $this->withoutExceptionHandling();
        Passport::actingAs($this->user, [], 'api');

        $this->jsonApi()
            ->withData([
                'type' => 'users',
                'id' => $this->user->id,
                'attributes' => [
                    'password' => 'secret_Password1',
                    'password_confirmation' => 'some_other_password',
                ],
            ])
            ->patch($this->route)
            ->assertStatus(422);
    }

    #[Test]
    public function user_can_not_update_another_user_account(): void
    {
        // $this->withoutExceptionHandling();
        Passport::actingAs(User::factory()->create(), [], 'api');

        $this->jsonApi()
            ->withData([
                'type' => 'users',
                'id' => $this->user->id,
                'attributes' => [
                    'name' => 'username',
                ],
            ])
            ->patch($this->route)
            ->assertStatus(404);
    }

    #[Test]
    public function guest_can_not_update_user_account(): void
    {
        // $this->withoutExceptionHandling();
        $this->jsonApi()
            ->withData([
                'type' => 'users',
                'id' => $this->user->id,
                'attributes' => [
                    'name' => 'username',
                ],
            ])
            ->patch($this->route)
            ->assertStatus(401);
    }
}
