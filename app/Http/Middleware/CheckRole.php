<?php

namespace App\Http\Middleware;

use Illuminate\Auth\Middleware\Authenticate as Middleware;

class CheckRole extends Middleware
{
    /**
     * Get the path the user should be redirected to when they are not authenticated.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return string|null
     */
    protected function redirectTo($request)
    {
        if (Auth::user()->role_id == 1) {
            return redirect(route('dashboard_index'));
        }
        else{
            return redirect(abort(404));
        }
        return $next($request);
    }
}
