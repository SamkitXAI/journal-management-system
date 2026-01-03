<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class EnsureJournalEmailIsVerified
{
    public function handle(Request $request, Closure $next)
    {
        $user = $request->user('journal_user');

        if (! $user || $user->hasVerifiedEmail()) {
            return $next($request);
        }

        $slug = $request->route('journalSlug') ?? optional($user->journal)->slug;

        if ($request->expectsJson()) {
            abort(403, 'Your email address is not verified.');
        }

        return redirect()->route('journal.verification.notice', ['journalSlug' => $slug]);
    }
}
