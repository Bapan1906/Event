<?php

namespace App\Http\Middleware;

use Closure;

class CheckMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle($request, Closure $next)
    {
        if($request->session()->get('role_id') != '8d04d6df-586e-11ee-b0ba-505bc2e0fcfe') {

         return $next($request);   
        }
        return redirect('/connect/login')->with('error','You have not access');
    }
}
