<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RedirectIfJournalUnauthenticated
{
    // app/Http/Middleware/RedirectIfAuthenticated.php
    public function handle($request, Closure $next, ...$guards)
    {
        $guards = empty($guards) ? [null] : $guards;

        foreach ($guards as $guard) {
            if (Auth::guard($guard)->check()) {
                $user = Auth::guard($guard)->user();
                $role = strtolower($user->role ?? '');

                if ($role === 'author') {
                    return redirect()->route('author.dashboard');
                }
                if (in_array($role, ['editor', 'chief-editor'], true) && $user->journal) {
                    return redirect()->route('editor.dashboard', ['journalSlug' => $user->journal->slug]);
                }
                return redirect('/'); // fallback
            }
        }

        return $next($request);
    }
}
