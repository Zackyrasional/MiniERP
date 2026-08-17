<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureIsManager
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! auth()->check() || ! auth()->user()->isManager()) {
            abort(403, 'Akses ditolak. Halaman ini khusus untuk Manajer.');
        }

        return $next($request);
    }
}