<?php

namespace App\Http\Middleware;

use App\Support\Customer;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminOnly
{
    /**
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (! Customer::isAdmin()) {
            abort(403, 'Only administrators can open this page.');
        }

        return $next($request);
    }
}
