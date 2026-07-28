<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class UserRoles
{
    public function handle(Request $request, Closure $next)
    {
        $pageMenuId = $request->get('page_menu_id');

        if (! $pageMenuId) {
            abort(403, 'Page Not Found, You Dont Have Access To This Page.');
        }

        $hasAccess = $request->user()
            ->access_group()
            ->whereHas('access_menu', fn ($query) => $query->whereMenuId($pageMenuId))
            ->exists();

        if ($hasAccess) {
            $request->offsetUnset('page_menu_id');

            return $next($request);
        }

        abort(403, 'Page Not Found, You Dont Have Access To This Page.', ['page' => $pageMenuId]);
    }
}
