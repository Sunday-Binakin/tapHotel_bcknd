<?php

namespace App\Http\Middleware;

use App\Exceptions\Auth\AuthenticationException;
use App\Exceptions\Auth\UnauthorizedException;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        if (!$request->user()) {
            throw new AuthenticationException('You must be logged in to access this resource');
        }

        foreach ($roles as $role) {
            if ($request->user()->hasRole($role)) {
                return $next($request);
            }
        }

        throw new UnauthorizedException(
            'You do not have permission to perform this action',
            ['required_roles' => $roles]
        );
    }
}
