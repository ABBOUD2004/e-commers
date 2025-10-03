<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        // لو المستخدم مش مسجل دخول أو مش Admin
        if (!auth()->check() || auth()->user()->is_admin != 1) {
            abort(403, 'Unauthorized');
        }

        return $next($request);
    }
}
