<?php

namespace App\Http\Controllers\Journal;

use App\Http\Controllers\Controller;
use App\Models\Journal;
use App\Models\SectionType;
use Illuminate\Auth\Events\Registered;
use App\Models\JournalUser;
use Illuminate\Http\Request;

class JournalRegisterController extends Controller
{
    public function showRegisterForm($slug)
    {
        if (auth('journal_user')->check()) {
            $user = auth('journal_user')->user();

            // Check if the authenticated user belongs to the same journal
            if ($user->journal->slug !== $slug) {
                abort(403, 'You do not have access to this journal.');
            }

            // Redirect based on role
            if ($user->role === 'author') {
                return redirect()->route('journal.dashboard', ['journalSlug' => $slug]);
            } elseif (in_array($user->role, ['editor', 'chief-editor'])) {
                return redirect()->route('editor.dashboard', ['journalSlug' => $slug]);
            }

            // Optional fallback if role is not authorized
            auth('journal_user')->logout();
            return redirect()->route('journals.register', $slug)->withErrors(['email' => 'Role not authorized.']);
        }

        // Guest user, show registration form
        $journal = Journal::where('slug', $slug)
            ->with(['issues' => function ($query) {
                $query->where('is_current', true);
            }])
            ->firstOrFail();

        return view('journals.register', compact('journal'));
    }


    public function register(Request $request, $slug)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:journal_users,email',
            'password' => 'required|string|min:6',
            // other fields
        ]);

        $journal = Journal::where('slug', $slug)->firstOrFail();

        $user = JournalUser::create([
            'journal_id' => $journal->id,
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => bcrypt($validated['password']),
            'address' => $request->address,
            'college' => $request->college,
            'contact_number' => $request->contact_number,
            'role' => 'author',
        ]);

        event(new Registered($user)); // This triggers the email verification notification

        auth('journal_user')->login($user);
        
        return redirect()->route('journal.verification.notice', $slug);
    }
}
