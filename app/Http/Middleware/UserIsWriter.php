<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserIsWriter
{
     /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */

    public function handle(Request $request, Closure $next)
    {
        if (Auth::check() && Auth::user()->is_writer) {
            return $next($request);
        }
        return redirect()->route('homepage');
    }
}

