<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Inquiry;
use App\Notifications\RentalActivity;
use Illuminate\Support\Facades\DB;
use App\Models\Property;
use Illuminate\Http\Request;

class InquiryController extends Controller
{
    public function index()
    {
        $inquiries = Inquiry::where('user_id', auth()->id())
            ->with('property')
            ->latest()
            ->paginate(10);

        return view('inquiries.index', compact('inquiries'));
    }

    public function store(Request $request, Property $property)
    {
        abort_unless($property->status === 'approved', 404);
        abort_if($property->user_id === auth()->id(), 403);

        $validated = $request->validate([
            'subject' => 'nullable|string|max:255',
            'message' => 'required|string|max:2000',
        ]);

        DB::transaction(function () use ($property, $validated) {
            $inquiry = Inquiry::create([
                'property_id' => $property->id,
                'user_id' => auth()->id(),
                'subject' => $validated['subject'] ?? null,
                'message' => $validated['message'],
            ]);
            $property->user->notify(new RentalActivity(
                'New inquiry about '.$property->title.'.',
                route('landlord.inquiries.show', $inquiry),
            ));
        });

        return back()->with('success', 'Your inquiry has been sent.');
    }
}
