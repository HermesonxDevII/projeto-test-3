<?php

namespace App\Services;

use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Builder;

use App\Models\User;

class UserService
{
    public static function userRoleIs(User $user, $roleName)
    {
        return $user->role->name === $roleName;
    }

    public static function getUserDashboardRoute(User $user)
    {
        if (Self::userRoleIs($user, 'cms')) {
            return route('cms.dashboard.index');
        }

        if (Self::userRoleIs($user, 'site')) {
            return route('user.dashboard.index');
        }
    }

    public static function searchSiteUsers(Request $request)
    {
        $siteUsers = User::where('role_id', 2);

        if($request->has('siteUserSearchInput') && $request->siteUserSearchInput !== null) {
            $siteUserSearchInput = $request->siteUserSearchInput;

            $siteUsers->where( function(Builder $query) use($siteUserSearchInput) {
                $query
                    ->where('name', 'like', "%$siteUserSearchInput%")
                    ->orWhere('email', 'like', "%$siteUserSearchInput%");
            });
        }

        return $siteUsers;
    }
}