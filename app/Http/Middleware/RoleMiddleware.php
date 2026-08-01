<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class RoleMiddleware
{
   
public function handle(Request $request, Closure $next, ...$roles)
    {
        if (!auth()->check()) {
            return redirect('/login');
        }

        $user = $request->user();

        if (!in_array($user->role, $roles)) {
            abort(403);
        }

        return $next($request);
    }
}