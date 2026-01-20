<?php

namespace Tests\Feature\JsonApi\V1\Accounts\UserProfiles;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Laravel\Passport\Passport;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class UpdateUserProfileTest extends TestCase
{
    use RefreshDatabase;

    protected User $user;

    protected string $route;

    public function setUp(): void
    {
        parent::setUp();

        $this->user = User::factory()->hasProfile()->create();

        $this->route = route('v1.accounts.user-profiles.update', $this->user->profile);
    }

    #[Test]
    public function auth_user_can_update_his_own_accounts_user_profile(): void
    {
        // $this->withoutExceptionHandling();
        Passport::actingAs($this->user, [], 'api');

        $profile = $this->user->profile;

        $this->jsonApi()
            ->withData([
                'type' => 'user-profiles',
                'id' => $profile->id,
                'attributes' => [
                    'firstname' => $firstname = 'firstname',
                    'lastname' => $lastname = 'lastname',
                    'location' => $location = [
                        'address' => 'address',
                        'lat' => 0.0,
                        'long' => 0.0
                    ],
                    'phone' => $phone = [
                        'area_code' => '100',
                        'number' => '00000000'
                    ],
                ],
            ])
            ->patch($this->route)
            ->assertStatus(200);

        $this->assertDatabaseMissing('user_profiles', [
            'firstname' => $profile->firstname,
            'lastname' => $profile->lastname,
            'location' => $profile->location->toJson(),
            'phone' => $profile->phone->toJson(),
        ]);

        $this->assertDatabaseHas('user_profiles', [
            'firstname' => $firstname,
            'lastname' => $lastname,
            'location' => json_encode($location),
            'phone' => json_encode($phone),
        ]);
    }

    #[Test]
    public function auth_user_can_update_his_own_accounts_user_profile_firstname(): void
    {
        // $this->withoutExceptionHandling();
        Passport::actingAs($this->user, [], 'api');

        $profile = $this->user->profile;

        $this->jsonApi()
            ->withData([
                'type' => 'user-profiles',
                'id' => $profile->id,
                'attributes' => [
                    'firstname' => $firstname = 'firstname',
                ],
            ])
            ->patch($this->route)
            ->assertStatus(200);

        $this->assertDatabaseMissing('user_profiles', [
            'firstname' => $profile->firstname,
        ]);

        $this->assertDatabaseHas('user_profiles', [
            'firstname' => $firstname,
        ]);
    }

    #[Test]
    public function auth_user_can_update_his_own_accounts_user_profile_lastname(): void
    {
        // $this->withoutExceptionHandling();
        Passport::actingAs($this->user, [], 'api');

        $profile = $this->user->profile;

        $this->jsonApi()
            ->withData([
                'type' => 'user-profiles',
                'id' => $profile->id,
                'attributes' => [
                    'lastname' => $lastname = 'lastname',
                ],
            ])
            ->patch($this->route)
            ->assertStatus(200);

        $this->assertDatabaseMissing('user_profiles', [
            'lastname' => $profile->lastname,
        ]);

        $this->assertDatabaseHas('user_profiles', [
            'lastname' => $lastname,
        ]);
    }

    #[Test]
    public function auth_user_can_update_his_own_accounts_user_profile_location(): void
    {
        // $this->withoutExceptionHandling();
        Passport::actingAs($this->user, [], 'api');

        $profile = $this->user->profile;

        $this->jsonApi()
            ->withData([
                'type' => 'user-profiles',
                'id' => $profile->id,
                'attributes' => [
                    'location' => $location = [
                        'address' => 'address',
                        'lat' => 0.0,
                        'long' => 0.0
                    ],
                ],
            ])
            ->patch($this->route)
            ->assertStatus(200);

        $this->assertDatabaseMissing('user_profiles', [
            'location' => $profile->location->toJson(),
        ]);

        $this->assertDatabaseHas('user_profiles', [
            'location' => json_encode($location),
        ]);
    }

    #[Test]
    public function auth_user_can_update_his_own_accounts_user_profile_location_address(): void
    {
        // $this->withoutExceptionHandling();
        Passport::actingAs($this->user, [], 'api');

        $profile = $this->user->profile;

        $this->jsonApi()
            ->withData([
                'type' => 'user-profiles',
                'id' => $profile->id,
                'attributes' => [
                    'location' => $location = [
                        'address' => 'address',
                    ],
                ],
            ])
            ->patch($this->route)
            ->assertStatus(200);

        $this->assertTrue($location['address'] === $profile->fresh()->location->address);
    }

    #[Test]
    public function auth_user_can_update_his_own_accounts_user_profile_location_latitude(): void
    {
        // $this->withoutExceptionHandling();
        Passport::actingAs($this->user, [], 'api');

        $profile = $this->user->profile;

        $this->jsonApi()
            ->withData([
                'type' => 'user-profiles',
                'id' => $profile->id,
                'attributes' => [
                    'location' => $location = [
                        'lat' => 0.1,
                    ],
                ],
            ])
            ->patch($this->route)
            ->assertStatus(200);

        $this->assertTrue($location['lat'] === $profile->fresh()->location->lat);
    }

    #[Test]
    public function auth_user_can_update_his_own_accounts_user_profile_location_longitude(): void
    {
        // $this->withoutExceptionHandling();
        Passport::actingAs($this->user, [], 'api');

        $profile = $this->user->profile;

        $this->jsonApi()
            ->withData([
                'type' => 'user-profiles',
                'id' => $profile->id,
                'attributes' => [
                    'location' => $location = [
                        'long' => 0.1,
                    ],
                ],
            ])
            ->patch($this->route)
            ->assertStatus(200);

        $this->assertTrue($location['long'] === $profile->fresh()->location->long);
    }

    #[Test]
    public function auth_user_can_update_his_own_accounts_user_profile_phone(): void
    {
        // $this->withoutExceptionHandling();
        Passport::actingAs($this->user, [], 'api');

        $profile = $this->user->profile;

        $this->jsonApi()
            ->withData([
                'type' => 'user-profiles',
                'id' => $profile->id,
                'attributes' => [
                    'firstname' => $firstname = 'firstname',
                    'lastname' => $lastname = 'lastname',
                    'location' => $location = [
                        'address' => 'address',
                        'lat' => 0.0,
                        'long' => 0.0
                    ],
                    'phone' => $phone = [
                        'area_code' => '100',
                        'number' => '00000000'
                    ],
                ],
            ])
            ->patch($this->route)
            ->assertStatus(200);

        $this->assertDatabaseMissing('user_profiles', [
            'firstname' => $profile->firstname,
            'lastname' => $profile->lastname,
            'location' => $profile->location->toJson(),
            'phone' => $profile->phone->toJson(),
        ]);

        $this->assertDatabaseHas('user_profiles', [
            'firstname' => $firstname,
            'lastname' => $lastname,
            'location' => json_encode($location),
            'phone' => json_encode($phone),
        ]);
    }

    #[Test]
    public function location_address_is_of_type_string(): void
    {
        // $this->withoutExceptionHandling();
        Passport::actingAs($this->user, [], 'api');

        $profile = $this->user->profile;

        $this->jsonApi()
            ->withData([
                'type' => 'user-profiles',
                'id' => $profile->id,
                'attributes' => [
                    'location' => [
                        $attribute = 'address' => 0,
                    ],
                ],
            ])
            ->patch($this->route)
            ->assertError(422, [
                'source' => [
                    'pointer' => "/data/attributes/location/{$attribute}"
                ]
            ]);
    }

    #[Test]
    public function location_latitude_is_of_type_float(): void
    {
        // $this->withoutExceptionHandling();
        Passport::actingAs($this->user, [], 'api');

        $profile = $this->user->profile;

        // dd($profile->phone);

        $this->jsonApi()
            ->withData([
                'type' => 'user-profiles',
                'id' => $profile->id,
                'attributes' => [
                    'location' => [
                        $attribute = 'lat' => 'string',
                    ],
                ],
            ])
            ->patch($this->route)
            ->assertError(422, [
                'source' => [
                    'pointer' => "/data/attributes/location/{$attribute}"
                ]
            ]);
    }

    #[Test]
    public function location_longitude_is_of_type_float(): void
    {
        // $this->withoutExceptionHandling();
        Passport::actingAs($this->user, [], 'api');

        $profile = $this->user->profile;

        // dd($profile->phone);

        $this->jsonApi()
            ->withData([
                'type' => 'user-profiles',
                'id' => $profile->id,
                'attributes' => [
                    'location' => [
                        $attribute = 'long' => 'string',
                    ],
                ],
            ])
            ->patch($this->route)
            ->assertError(422, [
                'source' => [
                    'pointer' => "/data/attributes/location/{$attribute}"
                ]
            ]);
    }

    #[Test]
    public function phone_area_code_is_of_type_int(): void
    {
        // $this->withoutExceptionHandling();
        Passport::actingAs($this->user, [], 'api');

        $profile = $this->user->profile;

        // dd($profile->phone);

        $this->jsonApi()
            ->withData([
                'type' => 'user-profiles',
                'id' => $profile->id,
                'attributes' => [
                    'phone' => [
                        $attribute = 'area_code' => 'string',
                    ],
                ],
            ])
            ->patch($this->route)
            ->assertError(422, [
                'source' => [
                    'pointer' => "/data/attributes/phone/{$attribute}"
                ]
            ]);
    }


    #[Test]
    public function phone_number_is_of_type_int(): void
    {
        // $this->withoutExceptionHandling();
        Passport::actingAs($this->user, [], 'api');

        $profile = $this->user->profile;

        // dd($profile->phone);

        $this->jsonApi()
            ->withData([
                'type' => 'user-profiles',
                'id' => $profile->id,
                'attributes' => [
                    'phone' => [
                        $attribute = 'number' => 'string',
                    ],
                ],
            ])
            ->patch($this->route)
            ->assertError(422, [
                'source' => [
                    'pointer' => "/data/attributes/phone/{$attribute}"
                ]
            ]);
    }
}
