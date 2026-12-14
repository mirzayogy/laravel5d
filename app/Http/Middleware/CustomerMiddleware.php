<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CustomerMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if (auth()->user()->role !== 'customer') {
            return redirect()->route('dashboard')
                ->with('error', 'Halaman ini khusus Customer.');
        }

        return $next($request);
    }
}
