<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Property;
use App\Models\Report;
use App\Models\User;

class DashboardController extends Controller
{
   public function index()
{
    $stats = [
        'users' => User::count(),
        'tenants' => User::where('role', 'tenant')->count(),
        'landlords' => User::where('role', 'landlord')->count(),

        'properties' => Property::count(),
        'pending_properties' => Property::where('status', 'pending')->count(),

        'bookings' => Booking::count(),
        'reports' => Report::count(),
    ];

    $recentProperties = Property::with(['images', 'user'])
        ->latest()
        ->take(6)
        ->get();

    $recentUsers = User::latest()
        ->take(6)
        ->get();

    return view('admin.dashboard.index', compact(
        'stats',
        'recentProperties',
        'recentUsers'
    ));
}
}