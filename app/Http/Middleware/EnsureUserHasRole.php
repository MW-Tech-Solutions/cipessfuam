<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserHasRole
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if (! $user) {
            return redirect()->route('login')->with('error', 'Please sign in to access the IPESS Portal.');
        }

        if (! $user->is_active) {
            auth()->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')->with('error', 'Your portal account is currently deactivated. Contact the IPESS ICT Desk.');
        }

        // Super admin has access to administrative routes unless explicitly restricted,
        // and any user matching one of the listed roles is allowed.
        if (! empty($roles) && ! $user->hasRole($roles) && $user->role !== 'super_admin') {
            abort(403, 'You do not have permission to access this portal module.');
        }

        return $next($request);
    }
}
