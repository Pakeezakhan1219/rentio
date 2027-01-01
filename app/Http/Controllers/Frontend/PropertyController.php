<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Property;
use App\Services\BookingService;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;



class PropertyController extends Controller
{
   
public function index(Request $request)
{
    $rules = [
        'search' => 'nullable|string|max:255',
        'city' => 'nullable|string|max:100',
        'property_type' => 'nullable|in:house,apartment,portion,room,hostel,commercial',
        'rental_type' => 'nullable|in:daily,weekly,monthly',
        'min_price' => 'nullable|numeric|min:0',
        'max_price' => 'nullable|numeric|min:0',
        'bedrooms' => 'nullable|integer|min:0|max:255',
        'furnished' => 'nullable|in:0,1',
        'sort' => 'nullable|in:newest,price_asc,price_desc',
    ];
    if ($request->filled('min_price') && $request->filled('max_price')) {
        $rules['max_price'] .= '|gte:min_price';
    }
    $validator = Validator::make($request->query(), $rules, [
        'max_price.gte' => 'Maximum price must be at least the minimum price.',
    ]);
    if ($validator->fails()) {
        return redirect()->route('properties.index')->withErrors($validator)->withInput($request->query());
    }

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
        $query->whereRaw('LOWER(TRIM(city)) = ?', [mb_strtolower(trim($request->city))]);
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
    if ($request->filled('bedrooms')) {
        $query->where('bedrooms', '>=', $request->integer('bedrooms'));
    }
    if ($request->filled('furnished')) {
        $query->where('furnished', $request->boolean('furnished'));
    }

    // Use the same filters across all result pages, including only valid saved coordinates.
    $mapProperties = (clone $query)
        ->setEagerLoads([])
        ->whereBetween('latitude', [-90, 90])
        ->whereBetween('longitude', [-180, 180])
        ->get([
            'id',
            'title',
            'slug',
            'city',
            'area',
            'latitude',
            'longitude',
            'price',
            'rental_type',
        ])
        ->map(fn (Property $property) => [
            'title' => $property->title,
            'area' => $property->area,
            'city' => $property->city,
            'latitude' => (float) $property->latitude,
            'longitude' => (float) $property->longitude,
            'price' => (float) $property->price,
            'rental_type' => $property->rental_type,
            'url' => route('properties.show', $property->slug),
        ]);

    match ($request->input('sort', 'newest')) {
        'price_asc' => $query->orderBy('price')->orderByDesc('id'),
        'price_desc' => $query->orderByDesc('price')->orderByDesc('id'),
        default => $query->latest()->orderByDesc('id'),
    };
    $properties = $query->paginate(9)->withQueryString();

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
        'cities',
        'mapProperties'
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

    $bookedDates = $property->bookings()
        ->where('status', 'approved')
        ->where('check_out', '>', today())
        ->orderBy('check_in')
        ->get(['check_in', 'check_out'])
        ->map(fn ($booking) => [
            'start' => $booking->check_in->toDateString(),
            'end' => $booking->check_out->toDateString(),
        ]);

    return view('properties.show', compact(
        'property',
        'isSaved',
        'bookedDates'
    ));
}

    public function quote(Request $request, string $slug, BookingService $service)
    {
        $property = Property::where('slug', $slug)->where('status', 'approved')->firstOrFail();
        $dates = $request->validate([
            'check_in' => 'required|date_format:Y-m-d|after_or_equal:today',
            'check_out' => 'required|date_format:Y-m-d|after:check_in',
        ]);

        return response()->json($service->quote($property, $dates['check_in'], $dates['check_out']))
            ->header('Cache-Control', 'no-store');
    }

}