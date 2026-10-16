<?php

namespace Tests\Feature\JsonApi\V1\Admins\Plus;

use App\Models\Plu;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Laravel\Passport\Passport;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class DeletePluTest extends TestCase
{
    use RefreshDatabase;

    private Plu $plu;

    private string $route;

    public function setUp(): void
    {
        parent::setUp();

        $this->plu = Plu::factory()->create();

        $this->route = route('v1.admins.plus.destroy', $this->plu);
    }

    #[Test]
    public function admin_user_can_delete_any_plu(): void
    {
        // $this->withoutExceptionHandling();

        Passport::actingAs($this->admin, [], 'api');

        $response = $this->jsonApi()
            ->delete($this->route)
            // ->dump()
            ->assertStatus(204);

        $this->assertDatabaseMissing('plus', [
            'id' => $this->plu->id,
        ]);
    }

    #[Test]
    public function auth_user_can_not_delete_any_plu(): void
    {
        // $this->withoutExceptionHandling();

        $user = User::factory()->create();

        Passport::actingAs($user, [], 'api');

        $response = $this->jsonApi()
            ->delete($this->route)
            // ->dump()
            ->assertStatus(403);
    }

    #[Test]
    public function guest_user_can_not_delete_inactive_plu(): void
    {
        // $this->withoutExceptionHandling();

        $response = $this->jsonApi()
            ->delete($this->route)
            // ->dump()
            ->assertStatus(401);
    }
}
