<?php

namespace App\Http\Controllers\Landlord;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function index()
    {
        $bookings = Booking::whereHas('property', function ($query) {
            $query->where('user_id', auth()->id());
        })->with(['property', 'user'])
            ->latest()
            ->paginate(10);

        return view('landlord.bookings.index', compact('bookings'));
    }

    public function show(Booking $booking)
    {
        $this->authorizeOwner($booking);

        $booking->load(['property', 'user']);

        return view('landlord.bookings.show', compact('booking'));
    }

    public function update(Request $request, Booking $booking)
    {
        $this->authorizeOwner($booking);

        $validated = $request->validate([
            'status' => 'required|in:approved,rejected',
            'owner_response' => 'nullable|string|max:2000',
        ]);

        abort_unless($booking->status === 'pending', 422, 'This booking has already been processed.');

        $booking->update($validated);

        return back()->with('success', 'Booking request updated.');
    }

    private function authorizeOwner(Booking $booking): void
    {
        abort_unless(
            $booking->property()->where('user_id', auth()->id())->exists(),
            403
        );
    }
}