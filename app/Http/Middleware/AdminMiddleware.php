 <?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\User;

class AdminMiddleware
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = new User();
        $user = auth()->user();

        // Check if user is logged in and is admin
        if ($user && $user->role === 'admin') {
            return $next($request);
        }

        // Option 1: Show 403 Forbidden
        abort(403, 'Forbidden');

        // Option 2: Redirect to home page (uncomment if you prefer redirect)
        // return redirect('/home')->with('error', 'You do not have admin access.');
    }
} 