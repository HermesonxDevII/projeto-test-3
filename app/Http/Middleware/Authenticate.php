<?php

namespace App\Http\Middleware;

use Illuminate\Auth\Middleware\Authenticate as Middleware;

class Authenticate extends Middleware
{
    /**
     * Get the path the user should be redirected to when they are not authenticated.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return string|null
     */
    protected function redirectTo($request)
    {
        if (! $request->expectsJson()) {
            $requestedRouteName = $request->route()->getName();
            $requestedRouteNamePrefix = explode('.', $requestedRouteName)[0];

            if ($requestedRouteNamePrefix === 'user') {
                $request->session()->flash('open-login-modal', true);
                return route('site.home.index');
            }

            if ($requestedRouteNamePrefix === 'cms') {
                return route('cms.login.create');
            }

            return route('site.home.index');
        }
    }
}
