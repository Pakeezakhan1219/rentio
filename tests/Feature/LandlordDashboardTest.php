<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LandlordDashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get(route('landlord.dashboard'))->assertRedirect(route('login'));
    }

    public function test_tenant_cannot_open_the_landlord_dashboard(): void
    {
        $tenant = User::factory()->create();

        $this->actingAs($tenant)->get(route('landlord.dashboard'))->assertForbidden();
    }

    public function test_landlord_can_sign_in_and_open_the_dashboard(): void
    {
        $landlord = User::factory()->create();

        $this->artisan('rentio:make-landlord', ['email' => $landlord->email])->assertSuccessful();

        $this->get(route('landlord.dashboard'))->assertRedirect(route('login'));
        $this->post(route('login'), [
            'email' => $landlord->email,
            'password' => 'password',
        ])->assertRedirect(route('landlord.dashboard'));

        $this->get(route('landlord.dashboard'))
            ->assertOk()
            ->assertSee('LANDLORD OVERVIEW');
    }
}
