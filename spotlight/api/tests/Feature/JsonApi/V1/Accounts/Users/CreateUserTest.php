<?php

namespace Tests\Feature\JsonApi\V1\Accounts\Users;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Laravel\Passport\Passport;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class CreateUserTest extends TestCase
{
    use RefreshDatabase;

    private string $route;

    public function setUp(): void
    {
        parent::setUp();
        $this->route = route('v1.accounts.users.store');
    }

    /** 
     * IMPORTANT INFORMATION: User Factory creates a HASH of 'password' string;
     * The hashed string is the actual password and not the string 'password';
     * this ensures that the password used throughout the test contains:
     *  - at least 8 char
     *  - upper/lowercase letters
     *  - special characters
     *  Please refer to the password tests section for information on what is a valid password.
     */

    public function user_account_data(User $user): array
    {
        return [
            'type' => 'users',
            'attributes' => [
                'name' => $user->name,
                'email' => $user->email,
                'password' => $user->password,
                'password_confirmation' => $user->password_confirmation,
            ],
        ];
    }

    #[Test]
    public function guest_user_can_create_user_account(): void
    {
        // $this->withoutExceptionHandling();
        $user = User::factory()
            ->password_confirmed()
            ->unverified()
            ->make();

        // dd($user->password);

        $response = $this->jsonApi()
            ->withData($this->user_account_data($user))
            ->post($this->route)
            ->assertStatus(201);

        $this->assertDatabaseHas('users', [
            'id' => $user_id = $response->json('data.id'),
            'name' => $user->name,
            'email' => $user->email,
        ]);

        $this->assertDatabaseHas('user_profiles', [
            'user_id' => $user_id,
        ]);

        $new_user = User::withoutGlobalScopes()->firstWhere('id', $user_id);

        $this->assertTrue(
            password_verify($user->password, $new_user->password)
        );
    }

    #[Test]
    public function user_account_name_is_required(): void
    {
        // $this->withoutExceptionHandling();
        $user = User::factory()
            ->password_confirmed()
            ->make([
                $attribute = 'name' => null,
            ]);

        $this->jsonApi()
            ->withData($this->user_account_data($user))
            ->post($this->route)
            ->assertError(422, [
                'source' => [
                    'pointer' => "/data/attributes/{$attribute}"
                ]
            ]);
    }

    #[Test]
    public function user_account_name_is_unique(): void
    {
        // $this->withoutExceptionHandling();
        User::factory()->create([
            'name' => $name = 'username',
        ]);

        $user = User::factory()
            ->password_confirmed()
            ->make([
                $attribute = 'name' => $name,
            ]);

        $this->jsonApi()
            ->withData($this->user_account_data($user))
            ->post($this->route)
            ->assertError(422, [
                'source' => [
                    'pointer' => "/data/attributes/{$attribute}"
                ]
            ]);
    }

    #[Test]
    public function user_account_name_can_include_alphanum_underscore_period(): void
    {
        // $this->withoutExceptionHandling();
        $user = User::factory()
            ->password_confirmed()
            ->make([
                'name' => 'user.name_',
            ]);

        $this->jsonApi()
            ->withData($this->user_account_data($user))
            ->post($this->route)
            ->assertStatus(201);
    }

    #[Test]
    public function user_account_name_can_not_start_with_period(): void
    {
        // $this->withoutExceptionHandling();
        $user = User::factory()
            ->password_confirmed()
            ->make([
                $attribute = 'name' => '.username',
            ]);

        $this->jsonApi()
            ->withData($this->user_account_data($user))
            ->post($this->route)
            ->assertError(422, [
                'source' => [
                    'pointer' => "/data/attributes/{$attribute}"
                ]
            ]);
    }

    #[Test]
    public function user_account_name_can_not_end_with_period(): void
    {
        // $this->withoutExceptionHandling();
        $user = User::factory()
            ->password_confirmed()
            ->make([
                $attribute = 'name' => 'username.',
            ]);

        $this->jsonApi()
            ->withData($this->user_account_data($user))
            ->post($this->route)
            ->assertError(422, [
                'source' => [
                    'pointer' => "/data/attributes/{$attribute}"
                ]
            ]);
    }

    #[Test]
    public function user_account_name_can_start_with_underscore(): void
    {
        // $this->withoutExceptionHandling();
        $user = User::factory()
            ->password_confirmed()
            ->make([
                'name' => '_username',
            ]);

        $this->jsonApi()
            ->withData($this->user_account_data($user))
            ->post($this->route)
            ->assertStatus(201);
    }

    #[Test]
    public function user_account_name_can_end_with_underscore(): void
    {
        // $this->withoutExceptionHandling();
        $user = User::factory()
            ->password_confirmed()
            ->make([
                'name' => 'username_',
            ]);

        $this->jsonApi()
            ->withData($this->user_account_data($user))
            ->post($this->route)
            ->assertStatus(201);
    }

    #[Test]
    public function user_account_name_uppercase_letters_deserialized_using_strtolower(): void
    {
        // $this->withoutExceptionHandling();
        $user = User::factory()
            ->password_confirmed()
            ->make([
                'name' => 'USERNAME',
            ]);

        $this->jsonApi()
            ->withData($this->user_account_data($user))
            ->post($this->route)
            ->assertStatus(201);

        $this->assertDatabaseHas('users', [
            'name' => strtolower($user->name),
        ]);
    }

    #[Test]
    public function user_account_name_can_not_have_special_characters(): void
    {
        // $this->withoutExceptionHandling();
        $user = User::factory()
            ->password_confirmed()
            ->make([
                $attribute = 'name' => 'user name',
            ]);

        $this->jsonApi()
            ->withData($this->user_account_data($user))
            ->post($this->route)
            ->assertError(422, [
                'source' => [
                    'pointer' => "/data/attributes/{$attribute}"
                ]
            ]);
    }

    #[Test]
    public function user_account_email_is_required(): void
    {
        // $this->withoutExceptionHandling();
        $user = User::factory()
            ->password_confirmed()
            ->make([
                $attribute = 'email' => null,
            ]);

        $this->jsonApi()
            ->withData($this->user_account_data($user))
            ->post($this->route)
            ->assertError(422, [
                'source' => [
                    'pointer' => "/data/attributes/{$attribute}"
                ]
            ]);
    }

    #[Test]
    public function user_account_email_is_valid(): void
    {
        // $this->withoutExceptionHandling();
        $user = User::factory()
            ->password_confirmed()
            ->make([
                $attribute = 'email' => 'string',
            ]);

        $this->jsonApi()
            ->withData($this->user_account_data($user))
            ->post($this->route)
            ->assertError(422, [
                'source' => [
                    'pointer' => "/data/attributes/{$attribute}"
                ]
            ]);
    }

    #[Test]
    public function user_account_email_is_unique(): void
    {
        // $this->withoutExceptionHandling();
        User::factory()->create([
            'email' => $email = 'test@example.com'
        ]);

        $user = User::factory()
            ->password_confirmed()
            ->make([
                $attribute = 'email' => $email,
            ]);

        $this->jsonApi()
            ->withData($this->user_account_data($user))
            ->post($this->route)
            ->assertError(422, [
                'source' => [
                    'pointer' => "/data/attributes/{$attribute}"
                ]
            ]);
    }

    #[Test]
    public function user_account_password_is_required(): void
    {
        // $this->withoutExceptionHandling();
        $user = User::factory()
            ->make([
                $attribute = 'password' => null,
            ]);

        $this->jsonApi()
            ->withData($this->user_account_data($user))
            ->post($this->route)
            ->assertError(422, [
                'source' => [
                    'pointer' => "/data/attributes/{$attribute}"
                ]
            ]);
    }

    #[Test]
    public function user_account_password_is_min_8_char_long(): void
    {
        // $this->withoutExceptionHandling();
        $user = User::factory()->make();

        $this->jsonApi()
            ->withData([
                'type' => 'users',
                'attributes' => [
                    'name' => $user->name,
                    'email' => $user->email,
                    $attribute = 'password' => 'S3cret_',
                    'password_confirmation' => 'S3cret_'
                ],
            ])
            ->post($this->route)
            ->assertError(422, [
                'source' => [
                    'pointer' => "/data/attributes/{$attribute}"
                ]
            ]);
    }

    #[Test]
    public function user_account_password_has_at_least_1_uppercase_letter(): void
    {
        // $this->withoutExceptionHandling();
        $user = User::factory()->make();

        // dd(preg_match('/[A-Z]/s', 'secretPassword'));

        $this->jsonApi()
            ->withData([
                'type' => 'users',
                'attributes' => [
                    'name' => $user->name,
                    'email' => $user->email,
                    $attribute = 'password' => 'secret_password1',
                    'password_confirmation' => 'secret_password1'
                ],
            ])
            ->post($this->route)
            ->assertError(422, [
                'source' => [
                    'pointer' => "/data/attributes/{$attribute}"
                ]
            ]);
    }

    #[Test]
    public function user_account_password_has_at_least_1_number(): void
    {
        // $this->withoutExceptionHandling();
        $user = User::factory()->make();

        // dd(preg_match('/[A-Z]/s', 'secretPassword'));

        $this->jsonApi()
            ->withData([
                'type' => 'users',
                'attributes' => [
                    'name' => $user->name,
                    'email' => $user->email,
                    $attribute = 'password' => 'secret_Password',
                    'password_confirmation' => 'secret_Password'
                ],
            ])
            ->post($this->route)
            ->assertError(422, [
                'source' => [
                    'pointer' => "/data/attributes/{$attribute}"
                ]
            ]);
    }

    #[Test]
    public function user_account_password_has_at_least_1_special_character(): void
    {
        // $this->withoutExceptionHandling();
        $user = User::factory()->make();

        // dd(preg_match('/[A-Z]/s', 'secretPassword'));

        $this->jsonApi()
            ->withData([
                'type' => 'users',
                'attributes' => [
                    'name' => $user->name,
                    'email' => $user->email,
                    $attribute = 'password' => 'secretPassword1',
                    'password_confirmation' => 'secretPassword1'
                ],
            ])
            ->post($this->route)
            ->assertError(422, [
                'source' => [
                    'pointer' => "/data/attributes/{$attribute}"
                ]
            ]);
    }

    #[Test]
    public function user_account_password_confirmation_is_required(): void
    {
        // $this->withoutExceptionHandling();
        $user = User::factory()->make();
        $attribute = 'password_confirmation';

        $this->jsonApi()
            ->withData($this->user_account_data($user))
            ->post($this->route)
            ->assertError(422, [
                'source' => [
                    'pointer' => "/data/attributes/{$attribute}"
                ]
            ]);
    }

    #[Test]
    public function user_account_password_confirmation_must_match_password(): void
    {
        // $this->withoutExceptionHandling();
        $user = User::factory()
            ->password_confirmed()
            ->make([
                $attribute = 'password_confirmation' => 'some_other_password'
            ]);

        $this->jsonApi()
            ->withData($this->user_account_data($user))
            ->post($this->route)
            ->assertError(422, [
                'source' => [
                    'pointer' => "/data/attributes/{$attribute}"
                ]
            ]);
    }
}
