<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LandlordAccountController extends Controller
{
    public function start(Request $request): RedirectResponse
    {
        if (!$request->user()) {
            return redirect()->route('landlord.register');
        }

        return redirect()->route(match ($request->user()->role) {
            'tenant' => 'landlord.upgrade',
            'landlord' => 'landlord.properties.create',
            'admin' => 'admin.dashboard',
            default => abort(403),
        });
    }

    public function edit(): View
    {
        return view('account.become-landlord');
    }

    public function update(Request $request): RedirectResponse
    {
        $request->validate(['confirm' => ['required', 'accepted']]);

        User::whereKey($request->user()->id)
            ->where('role', 'tenant')
            ->update(['role' => 'landlord']);

        $request->user()->refresh();
        abort_unless($request->user()->role === 'landlord', 403);
        $request->session()->regenerate();

        return redirect()->route('landlord.dashboard')
            ->with('success', 'Your account is now a landlord account. Your saved rentals and bookings are still available.');
    }
}
