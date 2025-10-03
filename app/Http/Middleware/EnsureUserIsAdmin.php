<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate; // <-- Import Gate
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        // Jika pengguna TIDAK diizinkan oleh Gate 'is-admin'
        if (! Gate::allows('is-admin')) {
            // Hentikan proses dan tampilkan halaman error 403 Forbidden
            abort(403);
        }

        // Jika diizinkan, lanjutkan permintaan ke Controller
        return $next($request);
    }
}