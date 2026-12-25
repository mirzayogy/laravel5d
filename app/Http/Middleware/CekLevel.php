<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CekLevel
{
    /**
     * Only let users with one of the given levels through.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next, string ...$levels): Response
    {
        abort_unless(in_array($request->user()->level, $levels, true), 403, 'Anda tidak memiliki akses ke halaman ini.');

        return $next($request);
    }
}
