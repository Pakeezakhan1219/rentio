<?php

namespace App\Http\Controllers\Landlord;

use App\Http\Controllers\Controller;
use App\Models\Amenity;
use App\Models\Property;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PropertyController extends Controller
{
    public function index()
    {
        $properties = Property::where('user_id', Auth::id())
            ->with('images')
            ->latest()
            ->paginate(10);

        return view('landlord.properties.index', compact('properties'));
    }

    public function create()
    {
        $amenities = Amenity::orderBy('name')->get();

        return view('landlord.properties.create', compact('amenities'));
    }

    public function store(Request $request)
    {
        $validated = $this->validateProperty($request);

        // Remove fields that do not belong to the properties table.
        $propertyData = collect($validated)
            ->except(['amenities', 'images'])
            ->all();

        DB::transaction(function () use ($request, $validated, $propertyData) {
            $property = Property::create([
                ...$propertyData,
                'user_id' => Auth::id(),
                'slug' => Str::slug($validated['title']) . '-' . Str::lower(Str::random(6)),
                'status' => 'pending',
                'is_verified' => false,
            ]);

            $this->saveImages($request, $property);

            $property->amenities()->sync($validated['amenities'] ?? []);
        });

        return redirect()->route('landlord.properties.index')
            ->with('success', 'Property submitted for admin approval.');
    }

    public function show(Property $property)
    {
        $this->authorizeOwner($property);

        $property->load(['images', 'amenities']);

        return view('landlord.properties.show', compact('property'));
    }

    public function edit(Property $property)
    {
        $this->authorizeOwner($property);

        $property->load(['images', 'amenities']);

        $amenities = Amenity::orderBy('name')->get();

        return view('landlord.properties.edit', compact('property', 'amenities'));
    }

    public function update(Request $request, Property $property)
    {
        $this->authorizeOwner($property);

        $validated = $this->validateProperty($request, true);

        // Remove images and amenities before updating the property record.
        $propertyData = collect($validated)
            ->except(['amenities', 'images'])
            ->all();

        DB::transaction(function () use ($request, $validated, $property, $propertyData) {
            $property->update([
                ...$propertyData,
                'slug' => Str::slug($validated['title']) . '-' . Str::lower(Str::random(6)),
                'status' => 'pending',
                'is_verified' => false,
            ]);

            // Newly uploaded images are added without deleting existing images.
            $this->saveImages($request, $property);

            // Update the selected amenities.
            $property->amenities()->sync($validated['amenities'] ?? []);
        });

        return redirect()->route('landlord.properties.index')
            ->with('success', 'Property updated and submitted for approval.');
    }

    public function destroy(Property $property)
    {
        $this->authorizeOwner($property);

        $property->load('images');

        foreach ($property->images as $image) {
            Storage::disk('public')->delete($image->image_path);
        }

        $property->delete();

        return redirect()->route('landlord.properties.index')
            ->with('success', 'Property deleted successfully.');
    }

    private function authorizeOwner(Property $property): void
    {
        abort_unless($property->user_id === Auth::id(), 403);
    }

    private function validateProperty(Request $request, bool $updating = false): array
    {
        return $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'city' => 'required|string|max:100',
            'area' => 'required|string|max:150',
            'address' => 'nullable|string|max:1000',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',

            'property_type' => 'required|in:house,apartment,portion,room,hostel,commercial',
            'bedrooms' => 'required|integer|min:0|max:255',
            'bathrooms' => 'required|integer|min:0|max:255',
            'area_size' => 'nullable|numeric|min:0.01',
            'area_unit' => 'required|in:marla,sqft,sqyd,kanal',
            'furnished' => 'required|boolean',

            'rental_type' => 'required|in:daily,weekly,monthly',
            'price' => 'required|numeric|min:1',
            'security_deposit' => 'nullable|numeric|min:0',
            'advance_rent' => 'nullable|numeric|min:0',

            'amenities' => 'nullable|array',
            'amenities.*' => 'exists:amenities,id',

            'images' => ($updating ? 'nullable' : 'required') . '|array|max:10',
            'images.*' => 'image|mimes:jpg,jpeg,png,webp|max:5120',
        ]);
    }

    private function saveImages(Request $request, Property $property): void
    {
        if (!$request->hasFile('images')) {
            return;
        }

        $hasPrimary = $property->images()
            ->where('is_primary', true)
            ->exists();

        foreach ($request->file('images') as $index => $image) {
            $path = $image->store('properties', 'public');

            $property->images()->create([
                'image_path' => $path,
                'is_primary' => !$hasPrimary && $index === 0,
                'sort_order' => $property->images()->count(),
            ]);
        }
    }
}
