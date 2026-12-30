<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Report;
use App\Models\Property;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function store(Request $request, Property $property)
    {
        abort_unless($property->status === 'approved', 404);
        abort_if($property->user_id === auth()->id(), 403);

        $validated = $request->validate([
            'reason' => 'required|in:fake_listing,incorrect_information,fraud,inappropriate_content,other',
            'description' => 'nullable|string|max:2000',
        ]);

        Report::create([
            'user_id' => auth()->id(),
            'property_id' => $property->id,
            'reason' => $validated['reason'],
            'description' => $validated['description'] ?? null,
        ]);

        return back()->with('success', 'Your report has been submitted.');
    }
}