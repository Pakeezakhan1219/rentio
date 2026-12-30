<?php

namespace App\Http\Controllers\Landlord;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Inquiry;
use App\Models\Property;
use Illuminate\Support\Facades\Auth;


class DashboardController extends Controller
{

public function index()
{
    $userId = Auth::id();

    $stats = [
        'total_properties' => Property::where('user_id', $userId)->count(),

        'approved_properties' => Property::where('user_id', $userId)
            ->where('status', 'approved')
            ->count(),

        'pending_properties' => Property::where('user_id', $userId)
            ->where('status', 'pending')
            ->count(),

        'total_bookings' => Booking::whereHas('property', function ($query) use ($userId) {
            $query->where('user_id', $userId);
        })->count(),

        'pending_bookings' =>Booking::whereHas('property', function ($query) use ($userId) {
            $query->where('user_id', $userId);
        })->where('status', 'pending')->count(),

        'new_inquiries' => Inquiry::whereHas('property', function ($query) use ($userId) {
            $query->where('user_id', $userId);
        })->where('status', 'new')->count(),
    ];

    $recentBookings = Booking::with(['property', 'user'])
        ->whereHas('property', function ($query) use ($userId) {
            $query->where('user_id', $userId);
        })
        ->latest()
        ->take(5)
        ->get();

    $recentProperties = Property::where('user_id', $userId)
        ->with('images')
        ->latest()
        ->take(4)
        ->get();

    return view('landlord.dashboard', compact(
        'stats',
        'recentBookings',
        'recentProperties'
    ));
}

}