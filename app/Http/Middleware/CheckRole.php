<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CheckRole
{
    /**
     * Enforce role-based access control.
     * Usage: middleware('role:admin') or middleware('role:client')
     */
    public function handle(Request $request, Closure $next, string $role): mixed
    {
        if (!$request->user()) {
            return redirect()->route('login');
        }

        if ($request->user()->role !== $role) {
            // Redirect to their own portal instead of 403
            $redirect = $request->user()->isAdmin()
                ? route('admin.dashboard')
                : route('client.dashboard');

            return redirect($redirect)->with('error',
                'You do not have permission to access that area.'
            );
        }

        // Block inactive clients
        if ($role === 'client' && !$request->user()->is_active) {
            auth()->logout();
            return redirect()->route('login')
                ->with('error', 'Your account has been deactivated. Please contact the centre.');
        }

        return $next($request);
    }
}
