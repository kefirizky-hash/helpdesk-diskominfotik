<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CheckAccessLevels
{
    /**
     * Handle an incoming request.
     * Usage in routes: ->middleware('access:admin,user')
     *
     * @param  mixed  ...$allowed
     * @return mixed
     */
    public function handle(Request $request, Closure $next, ...$allowed)
    {
        if (! auth()->check()) {
            return redirect()->route('welcome');
        }

        $user = auth()->user();
        $code = $user->level->code ?? null;

        if (empty($allowed)) {
            return $next($request);
        }

        if (in_array($code, $allowed, true)) {
            return $next($request);
        }

        abort(403, 'Unauthorized.');
    }
}
