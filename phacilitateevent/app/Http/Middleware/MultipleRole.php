<?php

namespace App\Http\Middleware;

use Closure; // Helps pass the request to the next step.
use Illuminate\Support\Facades\Auth; 
use App\Models\Role; 

// This is the name of our gatekeeper (middleware).
class MultipleRole
{
    // The "handle" function is the main logic of the gatekeeper.
    
    public function handle($request, Closure $next, ...$roles)
    {
        // Step 1: Check if the user is logged in.
        if (!Auth::check()) {
            return redirect()->route('admin.login');
        }

        // Step 2: Get the logged-in user’s details.
        $user = Auth::user();

        // Step 3: Decide which roles are allowed.
        if (empty($roles)) {
           
            $allowedRoles = Role::where('id', '!=', 3)->pluck('id')->toArray();
        } else {
            // If roles are given use those as the allowed roles.
            $allowedRoles = $roles;
        }

        // Step 4: Check if the user’s role is in the allowed list.
        if (in_array($user->role_id, $allowedRoles)) {
            // If the user’s role is allowed, let them through to the page.
            return $next($request);
        }

        // Step 5: If the user’s role isn’t allowed, show a "403 Forbidden" error.
        abort(403, 'Unauthorized action.');
    }
}