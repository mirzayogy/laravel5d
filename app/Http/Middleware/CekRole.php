<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CekRole
{
    /**
     * Tolak pengguna yang role-nya tidak ada di daftar, contoh: role:pemilik,pengelola
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next, string ...$role): Response
    {
        abort_unless(in_array($request->user()?->role, $role, true), 403, 'Anda tidak memiliki akses ke halaman ini.');

        return $next($request);
    }
}
