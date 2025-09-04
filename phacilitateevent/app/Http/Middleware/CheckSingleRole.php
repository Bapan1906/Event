<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CheckSingleRole
{
    public function handle($request, Closure $next, $role)
    {
        // Check if the user is authenticated
        if (!$request->session()->has('role_id')) {
            return redirect()->route('login');
        }

        // Check if the user has the required role
        if ($request->session()->get('role_id') !== $role) {
            abort(403, 'Unauthorized action.');
        }

        return $next($request);
    }
}
