<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\Property;
use App\Models\User;
use App\Notifications\RentalActivity;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class BookingService
{
    public function hasConflict(Property $property, string $checkIn, string $checkOut, ?int $except = null): bool
    {
        return $property->bookings()
            ->where('status', 'approved')
            ->when($except, fn ($query) => $query->whereKeyNot($except))
            ->overlapping($checkIn, $checkOut)
            ->exists();
    }

    public function quote(Property $property, string $checkIn, string $checkOut): array
    {
        $days = (int) CarbonImmutable::parse($checkIn)->diffInDays(CarbonImmutable::parse($checkOut));
        $periodDays = match ($property->rental_type) {
            'daily' => 1,
            'weekly' => 7,
            'monthly' => 30,
        };
        $periods = (int) ceil($days / $periodDays);
        $rentCents = (int) round((float) $property->price * 100) * $periods;
        $depositCents = (int) round((float) ($property->security_deposit ?? 0) * 100);
        $advanceCents = min($rentCents, (int) round((float) ($property->advance_rent ?? 0) * 100));

        return [
            'days' => $days,
            'periods' => $periods,
            'period_days' => $periodDays,
            'rent' => $rentCents / 100,
            'security_deposit' => $depositCents / 100,
            'advance_rent' => $advanceCents / 100,
            'rent_and_deposit' => ($rentCents + $depositCents) / 100,
            'remaining_rent' => ($rentCents - $advanceCents) / 100,
            'available' => !$this->hasConflict($property, $checkIn, $checkOut),
        ];
    }

    public function create(Property $property, User $tenant, array $attributes): Booking
    {
        return DB::transaction(function () use ($property, $tenant, $attributes) {
            // Every booking mutation acquires the property lock first.
            $property = Property::whereKey($property->id)->lockForUpdate()->firstOrFail();
            abort_unless($property->status === 'approved', 404);
            abort_if((int) $property->user_id === (int) $tenant->id, 403);

            if ($this->hasConflict($property, $attributes['check_in'], $attributes['check_out'])) {
                throw ValidationException::withMessages(['check_in' => 'These dates are already booked. Choose another date range.']);
            }

            $existing = $property->bookings()->where('user_id', $tenant->id)
                ->whereIn('status', ['pending', 'approved'])
                ->whereDate('check_in', $attributes['check_in'])
                ->whereDate('check_out', $attributes['check_out'])->first();
            if ($existing) {
                return $existing;
            }

            $quote = $this->quote($property, $attributes['check_in'], $attributes['check_out']);
            $booking = $property->bookings()->create([
                ...$attributes,
                'user_id' => $tenant->id,
                'total_amount' => $quote['rent'],
            ]);

            $property->user->notify(new RentalActivity(
                'New booking request for '.$property->title.'.',
                route('landlord.bookings.show', $booking),
            ));

            return $booking;
        }, 3);
    }

    public function review(Booking $booking, User $owner, array $attributes): void
    {
        DB::transaction(function () use ($booking, $owner, $attributes) {
            $property = Property::whereKey($booking->property_id)->lockForUpdate()->firstOrFail();
            abort_unless((int) $property->user_id === (int) $owner->id, 403);
            $booking = Booking::whereKey($booking->id)->lockForUpdate()->firstOrFail();
            abort_unless($booking->status === 'pending', 422, 'This booking has already been processed.');

            if ($attributes['status'] === 'approved' && $this->hasConflict(
                $property, $booking->check_in->toDateString(), $booking->check_out->toDateString(), $booking->id
            )) {
                throw ValidationException::withMessages(['status' => 'Another approved booking overlaps these dates.']);
            }

            $booking->update($attributes);
            $booking->user->notify(new RentalActivity(
                'Your booking for '.$property->title.' was '.$booking->status.'.',
                route('bookings.show', $booking),
            ));
        }, 3);
    }

    public function cancel(Booking $booking, User $tenant): bool
    {
        return DB::transaction(function () use ($booking, $tenant) {
            $property = Property::whereKey($booking->property_id)->lockForUpdate()->firstOrFail();
            $booking = Booking::whereKey($booking->id)->lockForUpdate()->firstOrFail();
            abort_unless((int) $booking->user_id === (int) $tenant->id, 403);
            if (!in_array($booking->status, ['pending', 'approved'], true)) {
                return false;
            }

            $booking->update(['status' => 'cancelled']);
            $property->user->notify(new RentalActivity(
                'A booking for '.$property->title.' was cancelled.',
                route('landlord.bookings.show', $booking),
            ));

            return true;
        }, 3);
    }
}
