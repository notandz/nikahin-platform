<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsCustomer
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->user() || ! $request->user()->isCustomer()) {
            abort(Response::HTTP_FORBIDDEN, 'Akses khusus pelanggan.');
        }

        return $next($request);
    }
}
