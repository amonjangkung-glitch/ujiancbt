<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, string $role)
    {
        // Cek apakah user sudah login dan punya role yang sesuai
        if (! $request->user() || $request->user()->role !== $role) {
            abort(403, 'Halaman ini khusus ' . $role . '.');
        }

        return $next($request);
    }
}
