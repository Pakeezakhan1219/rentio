<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Property;
use Illuminate\Http\Request;

class PropertyController extends Controller
{
    public function index(Request $request)
    {
        $query = Property::with('user', 'images');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $properties = $query->latest()->paginate(10)->withQueryString();

        return view('admin.properties.index', compact('properties'));
    }

    public function show(Property $property)
    {
        $property->load(['user', 'images', 'amenities']);

        return view('admin.properties.show', compact('property'));
    }

    public function update(Request $request, Property $property)
    {
        $validated = $request->validate([
            'status' => 'required|in:approved,rejected,inactive',
        ]);

        $property->update([
            'status' => $validated['status'],
            'is_verified' => $validated['status'] === 'approved',
        ]);

        return back()->with('success', 'Property status updated.');
    }

    public function destroy(Property $property)
    {
        $property->delete();

        return redirect()->route('admin.properties.index')
            ->with('success', 'Property deleted successfully.');
    }
}