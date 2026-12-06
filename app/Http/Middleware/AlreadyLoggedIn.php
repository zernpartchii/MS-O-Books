<?php

namespace App\Http\Middleware;

use App\Support\Customer;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AlreadyLoggedIn
{
    /**
     * Signed-in customers have no use for the sign-in and sign-up pages.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (Customer::check()) {
            return redirect()->intended(route('account.index'));
        }

        return $next($request);
    }
}
