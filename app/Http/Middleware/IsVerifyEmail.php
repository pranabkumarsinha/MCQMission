<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class IsVerifyEmail
{
    public function handle(Request $request, Closure $next): Response
    {
        // If user is not logged in, let auth middleware handle it
        if (! Auth::check()) {
            return redirect()->route('login');
        }

        // If email is not verified
        if (! Auth::user()->is_email_verified) {

            Auth::logout();

            return redirect()->route('login')
                ->with('message', 'You need to confirm your account. Please check your email.');
        }

        return $next($request);
    }
}
