<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsLandlord
{
    public function handle(Request $request, Closure $next): Response
    {
        abort_unless($request->user()?->role === 'landlord', 403, 'A landlord account is required.');

        return $next($request);
    }
}
