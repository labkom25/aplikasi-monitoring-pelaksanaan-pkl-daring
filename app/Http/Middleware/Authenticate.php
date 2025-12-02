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
            if ($request->is('auth/v1/*') || $request->is('auth/v1/home')) {
                return route('student.login');
            }

            if ($request->is('admint/*') || $request->is('admint/home')) {
                return route('admin.login');
            }
        }
    }
}
