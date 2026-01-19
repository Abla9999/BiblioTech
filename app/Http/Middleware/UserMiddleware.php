<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class UserMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        // Utiliser isAdmin() au lieu de ->isAdmin()
        if (Auth::user()->isAdmin()) {
            return redirect()->route('admin.dashboard')->with('error', 'Les administrateurs doivent utiliser le panel admin.');
        }

        return $next($request);
    }
}