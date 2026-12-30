<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException;

class Role
{
    public function handle(Request $request, Closure $next, string $role)
    {
        $user = $request->user();
        if (! $user || ! in_array($user->role, ['owner', $role], true)) {
            throw new AccessDeniedHttpException('Forbidden');
        }

        return $next($request);
    }
}
