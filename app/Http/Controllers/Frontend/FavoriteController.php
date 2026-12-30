<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Favorite;
use App\Models\Property;

class FavoriteController extends Controller
{
    public function index()
    {
        $favorites = Favorite::where('user_id', auth()->id())
            ->with('property.images')
            ->latest()
            ->paginate(12);

        return view('favorites.index', compact('favorites'));
    }

    public function toggle(Property $property)
    {
        abort_unless($property->status === 'approved', 404);

        Favorite::where('user_id', auth()->id())
            ->where('property_id', $property->id)
            ->exists()
            ? Favorite::where('user_id', auth()->id())
                ->where('property_id', $property->id)
                ->delete()
            : Favorite::create([
                'user_id' => auth()->id(),
                'property_id' => $property->id,
            ]);

        return back()->with('success', 'Favorites updated.');
    }
}
