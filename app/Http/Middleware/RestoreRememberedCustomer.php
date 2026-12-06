<?php

namespace App\Http\Middleware;

use App\Support\Customer;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RestoreRememberedCustomer
{
    /**
     * When the session has expired but a "Remember me" cookie is present,
     * sign the customer back in before the page renders.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        Customer::restoreFromRememberCookie();

        return $next($request);
    }
}
