<?php

namespace App\Http\Controllers\Landlord;

use App\Http\Controllers\Controller;
use App\Models\Inquiry;
use App\Notifications\RentalActivity;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class InquiryController extends Controller
{
    public function index()
    {
        $inquiries = Inquiry::whereHas('property', function ($query) {
            $query->where('user_id', auth()->id());
        })->with(['property', 'user'])
            ->latest()
            ->paginate(10);

        return view('landlord.inquiries.index', compact('inquiries'));
    }

    public function show(Inquiry $inquiry)
    {
        $this->authorizeOwner($inquiry);

        $inquiry->load(['property', 'user']);

        if ($inquiry->status === 'new') {
            $inquiry->newQuery()->whereKey($inquiry->id)->where('status', 'new')->update(['status' => 'read']);
            $inquiry->refresh();
        }

        return view('landlord.inquiries.show', compact('inquiry'));
    }

    public function update(Request $request, Inquiry $inquiry)
    {
        $this->authorizeOwner($inquiry);

        $validated = $request->validate(['response' => 'required|string|max:2000']);

        DB::transaction(function () use ($inquiry, $validated) {
            $inquiry = Inquiry::whereKey($inquiry->id)->lockForUpdate()->firstOrFail();
            $inquiry->update([...$validated, 'status' => 'replied']);
            $inquiry->user->notify(new RentalActivity(
                'The landlord replied to your inquiry about '.$inquiry->property->title.'.',
                route('inquiries.index'),
            ));
        });

        return back()->with('success', 'Your reply has been sent.');
    }

    private function authorizeOwner(Inquiry $inquiry): void
    {
        abort_unless(
            $inquiry->property()->where('user_id', auth()->id())->exists(),
            403
        );
    }
}