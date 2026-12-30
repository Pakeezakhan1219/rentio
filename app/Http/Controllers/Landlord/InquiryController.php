<?php

namespace App\Http\Controllers\Landlord;

use App\Http\Controllers\Controller;
use App\Models\Inquiry;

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
            $inquiry->update(['status' => 'read']);
        }

        return view('landlord.inquiries.show', compact('inquiry'));
    }

    public function update(Inquiry $inquiry)
    {
        $this->authorizeOwner($inquiry);

        $inquiry->update(['status' => 'replied']);

        return back()->with('success', 'Inquiry marked as replied.');
    }

    private function authorizeOwner(Inquiry $inquiry): void
    {
        abort_unless(
            $inquiry->property()->where('user_id', auth()->id())->exists(),
            403
        );
    }
}