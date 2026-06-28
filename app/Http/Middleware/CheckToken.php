<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CheckToken
{
    public function handle(
        Request $request,
        Closure $next
    )
    {
        if(!session('token_valid'))
        {
            return redirect('/token');
        }

        return $next($request);
    }
}