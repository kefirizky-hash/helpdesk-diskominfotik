<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     * Usage in routes:
     * ->middleware('role:admin')
     * ->middleware('role:admin,teknisi')
     * ->middleware('role:admin,teknisi,user')
     *
     * @param  mixed  ...$roles
     * @return mixed
     */
    public function handle(Request $request, Closure $next, ...$roles)
    {
        // Cek apakah user sudah login
        if (! auth()->check()) {
            return redirect()->route('welcome');
        }

        $user = auth()->user();
        $userRole = $user->level->code ?? null;

        // Jika tidak ada role yang ditentukan, lanjutkan
        if (empty($roles)) {
            return $next($request);
        }

        // Cek apakah role user ada dalam daftar role yang diizinkan
        if (in_array($userRole, $roles, true)) {
            return $next($request);
        }

        // Jika role tidak sesuai, kembalikan error 403
        abort(403, 'Unauthorized. Akses ditolak untuk role: '.$userRole);
    }
}
