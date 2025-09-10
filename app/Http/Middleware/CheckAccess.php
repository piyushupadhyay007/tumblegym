<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\RoleAccess;

class CheckAccess
{
    public function handle(Request $request, Closure $next, $menu)
    {
        $user = auth()->user();


        if ($user && $user->role === 'admin') {
            return $next($request);
        }


        $roleAccess = RoleAccess::where('role', $user->role)->first();

        if ($roleAccess && in_array($menu, $roleAccess->menus ?? [])) {
            return $next($request);
        }

        abort(403, 'Unauthorized Access');
    }
}
