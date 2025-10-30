<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        $user = Auth::user();
      

      

        if (!$user) {
            abort(401, 'Unauthenticated. Please log in.');
        }

        if (!in_array($user->hasRole($roles), $roles)) {
           
            
            abort(403, 'Unauthorized action.');
        }

        return $next($request);
    }
}
