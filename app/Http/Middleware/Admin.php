<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class Admin
{
    public function handle(Request $request, Closure $next): Response
    {
        // Ensure user is authenticated
        if (! Auth::check()) {
            return redirect()->route('login');
        }

        // Check admin flag
        if (Auth::user()->is_admin === 1) {
            return $next($request);
        }

        // Not admin
        return redirect()
            ->route('home')
            ->with('error', 'Only admin can access!');
    }
}

