<?php

namespace App\Http\Middleware;

use Closure;

class EnsureRole
{
    public function handle($request, Closure $next, ...$roles)
    {
        $user = $request->user();
        if (! $user) abort(403);

        $role = strtolower($user->role ?? '');
        if (! in_array($role, array_map('strtolower', $roles), true)) {
            abort(403, 'Unauthorized role.');
        }
        return $next($request);
    }
}
