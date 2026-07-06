<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, ...$roles)
    {
        // cek apakah user sudah login
        if (!Auth::check()) {
            return redirect('/login');
        }

        $roleUser = Auth::user()->role;

        // cek apakah role sesuai yang diizinkan
        if (!in_array($roleUser, $roles)) {
            abort(403, 'Akses Ditolak');
        }

        return $next($request);
    }
}