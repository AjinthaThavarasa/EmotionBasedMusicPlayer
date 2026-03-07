<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class AdminMiddleware
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next)
    {
        // Make sure user is logged in
        if (!auth()->check()) {
            return redirect()->route('login')->with('error', 'Please log in.');
        }

        $user = auth()->user();

        // Allow only admins
        if ($user->role === 'admin') {
            return $next($request);
        }

        // Redirect non-admin users to their dashboard
        return redirect()->route('userdashboard')->with('error', 'You do not have admin access.');
    }
}
