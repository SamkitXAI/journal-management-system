<?php

namespace App\Http\Controllers\Journal;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use app\Models\JournalUser;

class JournalLoginController extends Controller
{
    public function login($journalSlug, $request)
    {
        // 1) Validate inputs (gives proper 422 + error bag instead of silent fail)
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        // 2) Attempt auth on the journal_user guard (remember is optional)
        if (auth('journal_user')->attempt($credentials, $request->boolean('remember'))) {
            // 3) Regenerate session to prevent fixation and refresh CSRF
            $request->session()->regenerate();

            $user = auth('journal_user')->user();

            // 4) If not verified, route them into the verify flow (preserves intended URL)
            if (! $user->hasVerifiedEmail()) {
                return redirect()->intended(
                    route('journal.verification.notice', ['journalSlug' => $journalSlug])
                );
            }

            // 5) Role-based landing
            return match (strtolower($user->role)) {
                'author' => redirect()->route('journal.dashboard', ['journalSlug' => $journalSlug]),
                'editor', 'chief-editor' => redirect()->route('editor.dashboard', ['journalSlug' => $journalSlug]),
                default => redirect()->route('journals.landing', ['journalSlug' => $journalSlug]),
            };
        }

        // 6) Invalid creds → back with errors, keep the email field
        return back()
            ->withErrors(['email' => 'Invalid credentials.'])
            ->onlyInput('email');
    }
}
