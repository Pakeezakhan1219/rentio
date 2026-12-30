<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Property;

class HomeController extends Controller
{
    public function index()
    {
        $featuredProperties = Property::with(['images', 'amenities', 'user'])
            ->where('status', 'approved')
            ->latest()
            ->take(6)
            ->get();

        $popularCities = Property::select('city')
            ->selectRaw('COUNT(*) as total_properties')
            ->where('status', 'approved')
            ->whereNotNull('city')
            ->groupBy('city')
            ->orderByDesc('total_properties')
            ->take(4)
            ->get();

        $types = [
            'house' => 'House',
            'apartment' => 'Apartment',
            'portion' => 'Portion',
            'room' => 'Room',
            'hostel' => 'Hostel',
            'commercial' => 'Commercial',
        ];

        $cities = Property::where('status', 'approved')
            ->whereNotNull('city')
            ->distinct()
            ->orderBy('city')
            ->pluck('city');

        return view('home', compact(
            'featuredProperties',
            'popularCities',
            'types',
            'cities'
        ));
    }
}
