<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Property;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(Request $request): View
    {
        $slug = $request->query('property');
        if (is_string($slug) && Property::where('slug', $slug)->where('status', 'approved')->exists()) {
            $request->session()->put('booking.return_slug', $slug);
        }

        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        $request->session()->regenerate();

        $request->session()->forget('url.intended');

        $slug = $request->session()->pull('booking.return_slug');
        if ($request->user()->role === 'tenant' && is_string($slug)
            && Property::where('slug', $slug)->where('status', 'approved')->exists()) {
            return redirect()->route('properties.show', $slug);
        }

        return redirect()->route($request->user()->accountRoute());
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}
