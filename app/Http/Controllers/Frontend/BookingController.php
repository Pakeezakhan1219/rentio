<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Property;
use App\Services\BookingService;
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

    public function store(Request $request, Property $property, BookingService $service)
    {
        abort_unless($property->status === 'approved', 404);
        abort_if($property->user_id === auth()->id(), 403);

        $validated = $request->validate([
            'check_in' => 'required|date_format:Y-m-d|after_or_equal:today',
            'check_out' => 'required|date_format:Y-m-d|after:check_in',
            'guests' => 'required|integer|min:1|max:50',
            'message' => 'nullable|string|max:1000',
        ]);

        $service->create($property, $request->user(), $validated);

        return redirect()->route('bookings.index')
            ->with('success', 'Your booking request has been submitted.');
    }

    public function show(Booking $booking)
    {
        abort_unless($booking->user_id === auth()->id(), 403);

        $booking->load('property.images');

        return view('bookings.show', compact('booking'));
    }

    public function destroy(Request $request, Booking $booking, BookingService $service)
    {
        abort_unless($booking->user_id === auth()->id(), 403);

        if (!$service->cancel($booking, $request->user())) {
            return back()->with('error', 'This booking cannot be cancelled.');
        }

        return back()->with('success', 'Booking cancelled successfully.');
    }
}