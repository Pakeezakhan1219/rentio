<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Property;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;



class PropertyController extends Controller
{
   
public function index(Request $request)
{
    $query = Property::query()
        ->with(['images', 'amenities'])
        ->where('status', 'approved');

    // Search by title, description, area or city
    if ($request->filled('search')) {
        $search = $request->search;

        $query->where(function ($q) use ($search) {
            $q->where('title', 'like', "%{$search}%")
                ->orWhere('description', 'like', "%{$search}%")
                ->orWhere('city', 'like', "%{$search}%")
                ->orWhere('area', 'like', "%{$search}%");
        });
    }

    // Filter by city
    if ($request->filled('city')) {
        $query->where('city', $request->city);
    }

    // Filter by property type
    if ($request->filled('property_type')) {
        $query->where('property_type', $request->property_type);
    }

    // Filter by rental period
    if ($request->filled('rental_type')) {
        $query->where('rental_type', $request->rental_type);
    }

    // Minimum price
    if ($request->filled('min_price')) {
        $query->where('price', '>=', $request->min_price);
    }

    // Maximum price
    if ($request->filled('max_price')) {
        $query->where('price', '<=', $request->max_price);
    }

    $properties = $query
        ->latest()
        ->paginate(9)
        ->withQueryString();

    $types = [
        'house',
        'apartment',
        'portion',
        'room',
        'hostel',
        'commercial',
    ];

    $cities = Property::where('status', 'approved')
        ->whereNotNull('city')
        ->distinct()
        ->orderBy('city')
        ->pluck('city');

    return view('properties.index', compact(
        'properties',
        'types',
        'cities'
    ));
}


 
public function show(string $slug)
{
    $property = Property::with([
        'images',
        'amenities',
        'user',
    ])
    ->where('slug', $slug)
    ->where('status', 'approved')
    ->firstOrFail();

    $isSaved = Auth::check()
        ? Auth::user()->favorites()
            ->where('property_id', $property->id)
            ->exists()
        : false;

    return view('properties.show', compact(
        'property',
        'isSaved'
    ));
}

}