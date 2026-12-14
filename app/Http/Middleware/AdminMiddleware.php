<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if (auth()->user()->role !== 'admin') {
            return redirect()->route('customer.home')
                ->with('error', 'Kamu tidak memiliki akses ke halaman Admin.');
        }

        return $next($request);
    }
}