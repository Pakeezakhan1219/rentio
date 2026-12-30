<?php

namespace Tests\Feature;

use App\Models\Property;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AccountSystemTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_pages_and_server_assigned_roles(): void
    {
        foreach (['register' => 'tenant', 'landlord.register' => 'landlord'] as $route => $role) {
            $this->get(route($route))->assertOk();
            $response = $this->post(route($route), [
                'name' => 'New member', 'email' => $role.'@example.com',
                'password' => 'password', 'password_confirmation' => 'password',
                'role' => 'admin',
            ]);
            $response->assertRedirect(route($role === 'tenant' ? 'home' : 'landlord.dashboard'));
            $this->assertDatabaseHas('users', ['email' => $role.'@example.com', 'role' => $role]);
            $this->post(route('logout'));
        }
    }

    public function test_shared_login_always_uses_role_destination(): void
    {
        foreach (['tenant' => 'home', 'landlord' => 'landlord.dashboard', 'admin' => 'admin.dashboard'] as $role => $destination) {
            $user = User::factory()->create(['role' => $role]);
            $this->withSession(['url.intended' => route('admin.dashboard')])
                ->post(route('login'), ['email' => $user->email, 'password' => 'password'])
                ->assertRedirect(route($destination));
            $this->get(route($destination))->assertOk();
            $this->post(route('logout'));
        }
    }

    public function test_upgrade_keeps_account_and_related_data(): void
    {
        $tenant = User::factory()->create();
        $owner = User::factory()->create(['role' => 'landlord']);
        $property = $this->property($owner);
        $tenant->favorites()->create(['property_id' => $property->id]);
        $tenant->bookings()->create([
            'property_id' => $property->id, 'check_in' => now()->addDay(),
            'check_out' => now()->addDays(3), 'guests' => 1, 'total_amount' => 90000,
        ]);
        $this->actingAs($tenant)->get(route('landlord.upgrade'))->assertOk();
        $this->post(route('landlord.upgrade.store'), ['confirm' => 1, 'role' => 'admin'])
            ->assertRedirect(route('landlord.dashboard'));
        $this->assertSame('landlord', $tenant->fresh()->role);
        $this->assertSame(1, $tenant->favorites()->count());
        $this->assertSame(1, $tenant->bookings()->count());
        $this->assertSame(2, User::count());
        $this->post(route('landlord.upgrade.store'), ['confirm' => 1])->assertForbidden();
    }

    public function test_roles_are_isolated_and_guests_must_log_in_for_actions(): void
    {
        $owner = User::factory()->create(['role' => 'landlord']);
        $property = $this->property($owner);
        $this->get('/')->assertOk();
        $this->get(route('properties.show', $property->slug))->assertOk();
        foreach (['bookings.store', 'favorites.toggle', 'inquiries.store'] as $route) {
            $this->post(route($route, $property))->assertRedirect(route('login'));
        }
        $this->get(route('landlord.dashboard'))->assertRedirect(route('login'));
        $this->get(route('admin.dashboard'))->assertRedirect(route('login'));
        $tenant = User::factory()->create();
        $this->actingAs($tenant)->get(route('landlord.dashboard'))->assertForbidden();
        $this->get(route('admin.dashboard'))->assertForbidden();
        $this->get(route('list-property'))->assertRedirect(route('landlord.upgrade'));
        $this->actingAs($owner)->get(route('admin.dashboard'))->assertForbidden();
        $this->get(route('landlord.upgrade'))->assertForbidden();
        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin)->get(route('landlord.dashboard'))->assertForbidden();
        $this->post(route('landlord.upgrade.store'), ['confirm' => 1])->assertForbidden();
    }

    public function test_renter_account_actions_and_pages(): void
    {
        $owner = User::factory()->create(['role' => 'landlord']);
        $property = $this->property($owner);
        $tenant = User::factory()->create();
        $this->actingAs($tenant)->post(route('favorites.toggle', $property))->assertRedirect();
        $this->get(route('favorites.index'))->assertOk()->assertSee($property->title);
        $this->post(route('inquiries.store', $property), ['message' => 'Can I view it?'])->assertRedirect();
        $this->get(route('inquiries.index'))->assertOk()->assertSee('Can I view it?');
        $this->post(route('bookings.store', $property), [
            'check_in' => now()->addDay()->toDateString(),
            'check_out' => now()->addDays(4)->toDateString(), 'guests' => 1,
        ])->assertRedirect(route('bookings.index'));
        $this->get(route('bookings.index'))->assertOk();
        $booking = $tenant->bookings()->firstOrFail();
        $this->get(route('bookings.show', $booking))->assertOk();
        $this->get(route('profile.edit'))->assertOk();
        $this->post(route('logout'));
        $this->get(route('password.request'))->assertOk()->assertSee('Email');
    }

    private function property(User $owner): Property
    {
        return Property::create([
            'user_id' => $owner->id, 'title' => 'Garden apartment', 'slug' => 'garden-apartment',
            'description' => 'A quiet rental.', 'city' => 'Lahore', 'area' => 'Gulberg',
            'property_type' => 'apartment', 'rental_type' => 'monthly', 'price' => 45000, 'status' => 'approved',
        ]);
    }
}
