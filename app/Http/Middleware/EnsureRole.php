<?php

namespace App\Http\Middleware;

use App\Enums\UserRole;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

final class EnsureRole
{
    /**
     * @param  Closure(Request): Response  $next
     */
    public function handle(Request $request, Closure $next, string $role): Response
    {
        $expected = UserRole::tryFrom($role);

        if ($expected === null || $request->user()?->role !== $expected) {
            abort(403);
        }

        return $next($request);
    }
}
