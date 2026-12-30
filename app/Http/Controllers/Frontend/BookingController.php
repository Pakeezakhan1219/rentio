<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Property;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function index()
    {
        $bookings = Booking::where('user_id', auth()->id())
            ->with('property.images')
            ->latest()
            ->paginate(10);

        return view('bookings.index', compact('bookings'));
    }

    public function store(Request $request, Property $property)
    {
        abort_unless($property->status === 'approved', 404);
        abort_if($property->user_id === auth()->id(), 403);

        $validated = $request->validate([
            'check_in' => 'required|date|after_or_equal:today',
            'check_out' => 'required|date|after:check_in',
            'guests' => 'required|integer|min:1|max:50',
            'message' => 'nullable|string|max:1000',
        ]);

        $days = (int) now()->parse($validated['check_in'])
            ->diffInDays(now()->parse($validated['check_out']));

        $total = match ($property->rental_type) {
            'daily' => $property->price * $days,
            'weekly' => $property->price * max(1, ceil($days / 7)),
            'monthly' => $property->price * max(1, ceil($days / 30)),
            default => 0,
        };

        Booking::create([
            'property_id' => $property->id,
            'user_id' => auth()->id(),
            'check_in' => $validated['check_in'],
            'check_out' => $validated['check_out'],
            'guests' => $validated['guests'],
            'total_amount' => $total,
            'message' => $validated['message'] ?? null,
        ]);

        return redirect()->route('bookings.index')
            ->with('success', 'Your booking request has been submitted.');
    }

    public function show(Booking $booking)
    {
        abort_unless($booking->user_id === auth()->id(), 403);

        $booking->load('property.images');

        return view('bookings.show', compact('booking'));
    }

    public function destroy(Booking $booking)
    {
        abort_unless($booking->user_id === auth()->id(), 403);

        if (!in_array($booking->status, ['pending', 'approved'])) {
            return back()->with('error', 'This booking cannot be cancelled.');
        }

        $booking->update(['status' => 'cancelled']);

        return back()->with('success', 'Booking cancelled successfully.');
    }
}