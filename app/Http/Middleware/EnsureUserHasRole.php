<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserHasRole
{
    // İstifadə: ->middleware('role:admin') və ya 'role:agent,admin'
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user=$request->user();

        abort_unless(
            $user && in_array($user->role->value, $roles, true),
            403,
            'Bu səhifəyə giriş icazəniz yoxdur.'
        );

        return $next($request);
    }
}
