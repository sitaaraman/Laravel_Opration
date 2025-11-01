<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Auth\Middleware\Authenticate;

class loginAuth
{
   
    public function handle(Request $request, Closure $next): Response
    {
        if(!auth()->check() && !$request->routeIs('user.login')){
            return redirect()->route('user.login');
        }

        if(auth()->check() && $request->routeIs('user.login')){
            return redirect()->route('user.index');
        }
        
        return $next($request);
    }
}
