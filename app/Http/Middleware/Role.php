<?php

namespace App\Http\Middleware;

use App\Services\UserService;
use Closure;
use Illuminate\Http\Request;

class Role
{
    public function handle(Request $request, Closure $next, $role)
    {
        $roleId = config('constants.roles.' . $role);

        if (!$roleId || !auth()->check()) {
            return redirect()->route('site.home.index');
        }

        $authUser = auth()->user();

        $authUserRole = $authUser->role->name;

        if ($authUserRole !== $role) {
            return redirect(UserService::getUserDashboardRoute($authUser));
        }

        return $next($request);
    }
}
