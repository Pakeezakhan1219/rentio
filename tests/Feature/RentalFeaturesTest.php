<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Inquiry;
use App\Models\Property;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RentalFeaturesTest extends TestCase
{
    use RefreshDatabase;

    public function test_conflicting_approvals_are_rejected_and_adjacent_stays_are_allowed(): void
    {
        [$owner, $tenant, $property] = $this->setupRental();
        $first = $this->booking($tenant, $property, 10, 15);
        $overlap = $this->booking($tenant, $property, 12, 20);
        $adjacent = $this->booking($tenant, $property, 15, 20);

        $this->actingAs($owner)->get(route('landlord.bookings.show', $first))->assertOk();
        $this->patch(route('landlord.bookings.update', $first), ['status' => 'approved'])
            ->assertRedirect()->assertSessionHasNoErrors();
        $this->patch(route('landlord.bookings.update', $overlap), ['status' => 'approved'])
            ->assertSessionHasErrors('status');
        $this->assertSame('pending', $overlap->fresh()->status);
        $this->patch(route('landlord.bookings.update', $adjacent), ['status' => 'approved'])
            ->assertSessionHasNoErrors();
        $this->assertSame('approved', $adjacent->fresh()->status);
        $this->assertSame(2, $tenant->notifications()->count());

        $this->actingAs($tenant)->delete(route('bookings.destroy', $first))->assertRedirect();
        $replacement = $this->booking($tenant, $property, 10, 15);
        $this->actingAs($owner)->patch(route('landlord.bookings.update', $replacement), ['status' => 'approved'])
            ->assertSessionHasNoErrors();
        $this->assertSame('approved', $replacement->fresh()->status);
    }

    public function test_requests_are_idempotent_and_cannot_book_approved_dates(): void
    {
        [$owner, $tenant, $property] = $this->setupRental();
        $attributes = ['check_in' => $this->day(10), 'check_out' => $this->day(15), 'guests' => 1];
        $this->actingAs($tenant)->post(route('bookings.store', $property), $attributes)->assertRedirect(route('bookings.index'));
        $this->post(route('bookings.store', $property), $attributes)->assertRedirect(route('bookings.index'));
        $this->assertSame(1, $property->bookings()->count());
        $this->assertSame(1, $owner->notifications()->count());
        $booking = $property->bookings()->first();
        $this->actingAs($owner)->patch(route('landlord.bookings.update', $booking), ['status' => 'approved']);
        $other = User::factory()->create();
        $this->actingAs($other)->post(route('bookings.store', $property), $attributes)->assertSessionHasErrors('check_in');
        $this->assertSame(1, $property->bookings()->count());
    }

    public function test_quote_matches_saved_rent_and_includes_deposit_and_advance_credit(): void
    {
        [$owner, $tenant, $property] = $this->setupRental();
        foreach (['daily' => [3, 3], 'weekly' => [8, 2], 'monthly' => [31, 2]] as $period => [$days, $units]) {
            $property->update(['rental_type' => $period, 'price' => 1250.25, 'security_deposit' => 500, 'advance_rent' => 1000]);
            $this->getJson(route('properties.quote', [$property->slug, 'check_in' => $this->day(1), 'check_out' => $this->day(1 + $days)]))
                ->assertOk()->assertJsonPath('rent', 1250.25 * $units)
                ->assertJsonPath('rent_and_deposit', 1250.25 * $units + 500)
                ->assertJsonPath('advance_rent', 1000)
                ->assertJsonPath('available', true);
            $this->actingAs($tenant)->post(route('bookings.store', $property), [
                'check_in' => $this->day(1), 'check_out' => $this->day(1 + $days), 'guests' => 1,
            ])->assertRedirect();
            $this->assertEquals(1250.25 * $units, $property->bookings()->latest('id')->first()->total_amount);
        }
        $this->getJson(route('properties.quote', [$property->slug, 'check_in' => $this->day(2), 'check_out' => $this->day(1)]))
            ->assertUnprocessable()->assertJsonValidationErrors('check_out');
        $property->update(['status' => 'pending']);
        $this->getJson(route('properties.quote', [$property->slug, 'check_in' => $this->day(1), 'check_out' => $this->day(2)]))->assertNotFound();
    }

    public function test_inquiry_replies_are_stored_notified_and_authorized(): void
    {
        [$owner, $tenant, $property] = $this->setupRental();
        $this->actingAs($tenant)->post(route('inquiries.store', $property), ['message' => 'May I visit?'])->assertRedirect();
        $inquiry = Inquiry::firstOrFail();
        $this->assertSame(1, $owner->notifications()->count());
        $stranger = User::factory()->create(['role' => 'landlord']);
        $this->actingAs($stranger)->patch(route('landlord.inquiries.update', $inquiry), ['response' => 'Bad'])->assertForbidden();
        $this->actingAs($owner)->get(route('landlord.inquiries.show', $inquiry))->assertOk()->assertSee('Reply to this inquiry');
        $this->patch(route('landlord.inquiries.update', $inquiry), ['response' => ''])->assertSessionHasErrors('response');
        $this->patch(route('landlord.inquiries.update', $inquiry), ['response' => 'Yes, tomorrow works.'])->assertSessionHasNoErrors();
        $this->assertSame('replied', $inquiry->fresh()->status);
        $this->assertSame('Yes, tomorrow works.', $inquiry->fresh()->response);
        $this->actingAs($tenant)->get(route('inquiries.index'))->assertOk()->assertSee('Yes, tomorrow works.');
        $notification = $tenant->notifications()->firstOrFail();
        $this->get(route('notifications.index'))->assertOk()->assertSee('landlord replied');
        $this->patch(route('notifications.update', $notification))->assertRedirect();
        $this->assertNotNull($notification->fresh()->read_at);
        $this->actingAs($stranger)->patch(route('notifications.update', $notification))->assertNotFound();
        $this->post(route('logout'));
        $this->get(route('notifications.index'))->assertRedirect(route('login'));
    }

    public function test_filters_validate_ranges_and_filter_map_and_sorted_results(): void
    {
        [$owner, $tenant, $property] = $this->setupRental();
        $property->update(['bedrooms' => 2, 'furnished' => true, 'latitude' => 31.5, 'longitude' => 74.3, 'price' => 9000]);
        $cheap = $property->replicate();
        $cheap->slug = 'cheap';
        $cheap->price = 5000;
        $cheap->save();
        $excluded = $property->replicate();
        $excluded->slug = 'unfurnished';
        $excluded->furnished = false;
        $excluded->save();

        $this->get('/properties?min_price=90000&max_price=10000')
            ->assertRedirect(route('properties.index'))->assertSessionHasErrors('max_price');
        $this->get('/properties?city=LAHORE&bedrooms=2&furnished=1&sort=price_asc')
            ->assertOk()->assertViewHas('properties', fn ($results) => $results->pluck('slug')->all() === ['cheap', 'garden-apartment'])
            ->assertViewHas('mapProperties', fn ($results) => $results->count() === 2);
        $this->assertSame('Lahore', $property->fresh()->city);
        $this->get('/properties?sort=not-a-column')->assertSessionHasErrors('sort');
    }

    public function test_tenant_returns_to_booking_property_after_login_without_open_redirects(): void
    {
        [$owner, $tenant, $property] = $this->setupRental();
        $this->get(route('login', ['property' => $property->slug]))->assertOk();
        $this->post(route('login'), ['email' => $tenant->email, 'password' => 'password'])
            ->assertRedirect(route('properties.show', $property->slug));
        $this->post(route('logout'));
        $this->get(route('login', ['property' => 'https://example.com']))->assertOk();
        $this->post(route('login'), ['email' => $tenant->email, 'password' => 'password'])
            ->assertRedirect(route('home'));
    }

    private function setupRental(): array
    {
        $owner = User::factory()->create(['role' => 'landlord']);
        $tenant = User::factory()->create();
        $property = Property::create([
            'user_id' => $owner->id, 'title' => 'Garden apartment', 'slug' => 'garden-apartment',
            'description' => 'A quiet rental.', 'city' => 'LAHORE', 'area' => 'Gulberg',
            'property_type' => 'apartment', 'rental_type' => 'monthly', 'price' => 45000, 'status' => 'approved',
        ]);

        return [$owner, $tenant, $property];
    }

    private function booking(User $tenant, Property $property, int $start, int $end): Booking
    {
        return $tenant->bookings()->create([
            'property_id' => $property->id, 'check_in' => $this->day($start),
            'check_out' => $this->day($end), 'guests' => 1, 'total_amount' => 45000,
        ]);
    }

    private function day(int $offset): string
    {
        return today()->addDays($offset)->toDateString();
    }
}