<?php
namespace App\Http\Middleware;

use Closure;

class CheckMultipleRole
{
    // public function hannndddle($request, Closure $next, ...$roles)
    // {
    //     // Check if the user is authenticated
    //     if (!$request->session()->has('role_id')) {
    //         return redirect()->route('login');
    //     }

    //     // Check if the user has any of the specified roles
    //     $userRole = $request->session()->get('role_id');
    //     if (!in_array($userRole, $roles)) {
    //         abort(403, 'Unauthorized action.');
    //     }

    //     return $next($request);
    // }



    public function handle($request, Closure $next, $roles)
    {
        $rolesArray = explode(',', $roles);  // Split by comma

        if (!$request->session()->has('role_id')) {
            return redirect()->route('login');
        }

        $userRole = $request->session()->get('role_id');

        if (!in_array($userRole, $rolesArray)) {
            abort(403, 'Unauthorized action.');
        }

        return $next($request);
    }

}
