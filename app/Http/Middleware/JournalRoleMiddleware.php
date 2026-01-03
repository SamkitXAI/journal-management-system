<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class JournalRoleMiddleware
{
    /**
     * Usage in routes: 'journal_role:editor,chief-editor'
     */
    public function handle(Request $request, Closure $next, ...$roles)
    {
        // Always check the correct guard for journals
        $user = Auth::guard('journal_user')->user();

        // Not authenticated on this guard
        if (!$user) {
            abort(401, 'Unauthorized.');
        }

        // Normalize roles for safe comparison
        $allowed = array_map(static fn($r) => strtolower(trim($r)), $roles);
        $userRole = strtolower(trim((string) $user->role));

        if (!in_array($userRole, $allowed, true)) {
            abort(403, 'Forbidden. You do not have the required role.');
        }

        return $next($request);
    }
}
