<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function showLoginForm(Request $request)
    {
        if (auth('journal_user')->check()) {
            $user = auth('journal_user')->user();

            if (! $user->hasVerifiedEmail()) {
                return redirect()->route('user.verification.notice');
            }

            // Role-based landing
            $role = strtolower($user->role);

            if ($role === 'author') {
                return redirect()->route('author.dashboard'); // /dashboard
            }

            if ($role === 'editor' || $role === 'chief-editor') {
                $journal = $user->journal; // belongsTo Journal
                if (! $journal) {
                    // ❗ Logout on the SAME guard
                    Auth::guard('journal_user')->logout();
                    $request->session()->invalidate();
                    $request->session()->regenerateToken();

                    return redirect()
                        ->route('register.form')
                        ->withErrors(['account' => 'Account not registered to a journal.']);
                }

                return redirect()->route('editor.dashboard', ['journalSlug' => $journal->slug]);
            }
        }

        return view('auth.register'); // your combined login/register view
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required'],
        ]);

        // ✅ Attempt on journal_user guard
        if (! Auth::guard('journal_user')->attempt($credentials, $request->boolean('remember'))) {
            return back()->withErrors(['email' => 'Invalid credentials.'])->onlyInput('email');
        }

        $request->session()->regenerate();
        $user = Auth::guard('journal_user')->user();

        // Email verification (if used)
        if (method_exists($user, 'hasVerifiedEmail') && ! $user->hasVerifiedEmail()) {
            return redirect()->route('user.verification.notice');
        }

        // Role-based landing
        $role = strtolower($user->role);

        if ($role === 'author') {
            return redirect()->route('author.dashboard'); // /dashboard
        }

        if ($role === 'editor' || $role === 'chief-editor') {
            $journal = $user->journal; // belongsTo Journal
            if (! $journal) {
                // ❗ Logout on the SAME guard
                Auth::guard('journal_user')->logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return redirect()
                    ->route('register.form')
                    ->withErrors(['account' => 'Account not registered to a journal.'])
                    ->withInput(['email' => $credentials['email']]);
            }

            return redirect()->route('editor.dashboard', ['journalSlug' => $journal->slug]);
        }

        // Unknown role -> logout on SAME guard
        Auth::guard('journal_user')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('register.form')
            ->withErrors(['account' => 'Your role is not configured. Please contact support.']);
    }

    public function logout(Request $request)
    {
        // ✅ Logout on the SAME guard
        Auth::guard('journal_user')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('register.form');
    }
}
