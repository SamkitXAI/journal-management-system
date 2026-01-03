<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Auth\Events\Verified;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use App\Models\JournalUser;

class VerificationController extends Controller
{
    public function showNotice(Request $request)
    {
        $user = $request->user('journal_user');
        if (! $user) abort(401);

        if ($user->hasVerifiedEmail()) {
            // simple role-based redirect after already verified
            return match (strtolower((string) $user->role)) {
                'author' => redirect()->route('author.dashboard'),
                'editor', 'chief-editor' => redirect()->route('editor.dashboard', ['journalSlug' => optional($user->journal)->slug]),
                default => redirect()->route('home'),
            };
        }

        return view('auth.verify-email'); // no $journal here
    }

    // Uses Laravel's typed request to validate id/hash & user
    public function verify(Request $request, $id, $hash)
    {
        // Load the intended user
        $user = JournalUser::findOrFail($id);

        // Validate the hash from the signed URL
        if (! hash_equals($hash, sha1($user->email))) {
            abort(403, 'Invalid verification link.');
        }

        // Already verified?
        if ($user->email_verified_at) {
            return redirect()->route('login.form')->with('status', 'already-verified');
        }

        // Mark verified
        $user->email_verified_at = now();
        $user->save();
        event(new Verified($user));

        // Send them to login or dashboard (they might not be logged in on this device)
        return redirect()->route('login.form')->with('status', 'verified');
    }

    public function resend(Request $request)
    {
        $user = $request->user('journal_user');
        if (! $user) abort(401);

        if ($user->hasVerifiedEmail()) {
            return redirect()->route('author.dashboard');
        }

        $user->sendEmailVerificationNotification();

        return back()->with('status', 'verification-link-sent');
    }
}
