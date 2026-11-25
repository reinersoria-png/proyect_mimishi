<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    public function handle(Request $request, Closure $next, string $rol): Response
    {
        $user = $request->user();

        abort_unless($user && $user->estado && $user->hasRole($rol), 403);

        return $next($request);
    }
}
