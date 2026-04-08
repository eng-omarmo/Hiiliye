<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next, string $role): Response
    {
        if (! $request->user() || $request->user()->role !== $role) {
            // If the user doesn't have the role, we could redirect them
            // For now, let's just abort with a 403 or redirect to home
            return redirect('/')->with('error', 'You do not have access to this area.');
        }

        return $next($request);
    }
}
