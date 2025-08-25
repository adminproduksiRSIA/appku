<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class IsAdmin
{
    public function handle(Request $request, Closure $next)
    {
        // pastikan user login dan is_admin = 1
        if (auth()->check() && auth()->user()->is_admin) {
            return $next($request);
        }

        // kalau bukan admin → forbidden
        abort(403, 'Unauthorized');
    }
}
