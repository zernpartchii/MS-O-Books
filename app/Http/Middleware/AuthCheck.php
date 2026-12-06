<?php

namespace App\Http\Middleware;

use App\Support\Customer;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AuthCheck
{
    /**
     * Only signed-in customers may continue. Others are sent to sign in and
     * returned to the page they wanted afterwards (their cart is untouched).
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (Customer::check()) {
            return $next($request);
        }

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Please sign in or create an account to continue.',
                'login_required' => true,
            ], 401);
        }

        if ($request->isMethod('GET')) {
            session()->put('url.intended', $request->fullUrl());
        }

        return redirect()->route('login')->with('info', 'Please sign in or create an account to continue.');
    }
}
