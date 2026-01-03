<?php

namespace App\Http\Controllers\Author;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;
use Illuminate\Mail\Message;
use App\Models\Article;
use App\Models\Journal;
use App\Models\Manuscript;
use App\Models\JournalUser;

class AuthorDashboardController extends Controller
{
    public function author_dashboard(Request $request)
    {
        // ✅ Read the authenticated user from the *journal_user* guard
        $user = $request->user('journal_user'); // same as Auth::guard('journal_user')->user()
        if (!$user) {
            abort(401, 'Unauthenticated.');
        }

        // Role gate (optionally redirect editors to their dashboard)
        $role = strtolower($user->role ?? '');
        if ($role !== 'author') {
            if (in_array($role, ['editor', 'chief-editor'], true) && $user->journal) {
                return redirect()->route('editor.dashboard', ['journalSlug' => $user->journal->slug]);
            }
            abort(403, 'Unauthorized. Only authors can access this dashboard.');
        }

        // --- Optional filter: ?journal={slug or id}
        $journalParam = $request->query('journal'); // e.g. ?journal=acta-medica or ?journal=12
        $selectedJournal = null;
        $journalIdFilter = null;

        if (!empty($journalParam)) {
            $selectedJournal = Journal::where('slug', $journalParam)
                ->orWhere('id', $journalParam)
                ->first();
            $journalIdFilter = $selectedJournal?->id;
        }

        $authorId = $user->getKey();

        // --- Base builders (site-wide for this author)
        $manuscriptsBase = Manuscript::where('user_id', $authorId);
        $articlesBase = Article::where('user_id', $authorId);

        if ($journalIdFilter) {
            $manuscriptsBase->where('journal_id', $journalIdFilter);
            $articlesBase->where('journal_id', $journalIdFilter);
        }

        // --- Lists
        $unpublishedManuscripts = (clone $manuscriptsBase)
            ->whereNotIn('status', ['published'])
            ->latest()
            ->paginate(10, ['*'], 'manuscripts')
            ->appends($request->query());

        $acceptedManuscripts = (clone $manuscriptsBase)
            ->where('status', 'accepted')
            ->latest()
            ->paginate(10, ['*'], 'accepted')
            ->appends($request->query());

        $publishedArticles = (clone $articlesBase)
            ->where(function ($q) {
                $q->where('status', 'published')
                    ->orWhere('status_label', 'Published');
            })
            ->latest()
            ->paginate(10, ['*'], 'articles')
            ->appends($request->query());

        // --- Metrics
        $total = (clone $manuscriptsBase)->count() + (clone $articlesBase)->count();
        $inReview = (clone $manuscriptsBase)->where('status', 'under_review')->count();
        $revision = (clone $manuscriptsBase)->where(function ($q) {
            $q->where('status', 'revision_required')
                ->orWhere('status_label', 'Revision Required');
        })->count();
        $accepted = (clone $manuscriptsBase)->where('status', 'accepted')->count();

        // --- Journals available for this author (from both manuscripts & articles)
        $journalIds = Manuscript::where('user_id', $authorId)->distinct()->pluck('journal_id')
            ->merge(Article::where('user_id', $authorId)->distinct()->pluck('journal_id'))
            ->filter()
            ->unique()
            ->values();

        $journals = Journal::whereIn('id', $journalIds)->get(['id', 'name', 'slug']);

        return view('authors.dashboard', [
            'user' => $user,
            'unpublishedManuscripts' => $unpublishedManuscripts,
            'acceptedManuscripts' => $acceptedManuscripts,
            'publishedArticles' => $publishedArticles,
            'total' => $total,
            'inReview' => $inReview,
            'revision' => $revision,
            'accepted' => $accepted,
            'journals' => $journals,
            'selectedJournal' => $selectedJournal, // null = “All journals”
        ]);
    }

    public function author_submissions(Request $request)
    {
        // ✅ Auth (journal_user guard) + role gating
        $user = $request->user('journal_user');
        if (!$user)
            abort(401, 'Unauthenticated.');
        if (strtolower($user->role ?? '') !== 'author')
            abort(403, 'Unauthorized.');

        $authorId = $user->getKey();

        // Filters
        $type = strtolower($request->query('type', 'all')); // all|in_review|revision|accepted|published
        $journalParam = $request->query('journal');                 // slug or id
        $q = trim((string) $request->query('q', ''));    // simple title search

        // Resolve journal filter
        $selectedJournal = null;
        $journalIdFilter = null;
        if (!empty($journalParam)) {
            $selectedJournal = \App\Models\Journal::where('slug', $journalParam)
                ->orWhere('id', $journalParam)
                ->first();
            $journalIdFilter = $selectedJournal?->id;
        }

        // Base builders
        $manuscriptsBase = \App\Models\Manuscript::where('user_id', $authorId);
        $articlesBase = \App\Models\Article::where('user_id', $authorId);

        if ($journalIdFilter) {
            $manuscriptsBase->where('journal_id', $journalIdFilter);
            $articlesBase->where('journal_id', $journalIdFilter);
        }

        if ($q !== '') {
            $manuscriptsBase->where('title', 'like', "%{$q}%");
            $articlesBase->where('title', 'like', "%{$q}%");
        }

        // Buckets
        $unpublishedQuery = (clone $manuscriptsBase)
            ->whereNotIn('status', ['accepted', 'published']);

        $inReviewQuery = (clone $manuscriptsBase)
            ->where('status', 'under_review');

        $revisionQuery = (clone $manuscriptsBase)
            ->where(function ($x) {
                $x->where('status', 'revision_required')
                    ->orWhere('status_label', 'Revision Required');
            });

        $acceptedQuery = (clone $manuscriptsBase)
            ->where('status', 'accepted');

        $publishedQuery = (clone $articlesBase)
            ->where(function ($q) {
                $q->where('status', 'published')
                    ->orWhere('status_label', 'Published');
            });

        // Decide which list(s) to show based on ?type=
        $perPage = 10;
        $unpublishedManuscripts = null;
        $acceptedManuscripts = null;
        $publishedArticles = null;

        switch ($type) {
            case 'in_review':
                $unpublishedManuscripts = $inReviewQuery->latest()
                    ->paginate($perPage, ['*'], 'manuscripts')->appends($request->query());
                break;

            case 'revision':
                $unpublishedManuscripts = $revisionQuery->latest()
                    ->paginate($perPage, ['*'], 'manuscripts')->appends($request->query());
                break;

            case 'accepted':
                $acceptedManuscripts = $acceptedQuery->latest()
                    ->paginate($perPage, ['*'], 'accepted')->appends($request->query());
                break;

            case 'published':
                $publishedArticles = $publishedQuery->latest()
                    ->paginate($perPage, ['*'], 'articles')->appends($request->query());
                break;

            case 'all':
            default:
                // default view like dashboard: show all three buckets
                $unpublishedManuscripts = $unpublishedQuery->latest()
                    ->paginate($perPage, ['*'], 'manuscripts')->appends($request->query());

                $acceptedManuscripts = $acceptedQuery->latest()
                    ->paginate($perPage, ['*'], 'accepted')->appends($request->query());

                $publishedArticles = $publishedQuery->latest()
                    ->paginate($perPage, ['*'], 'articles')->appends($request->query());
                break;
        }

        // Metrics for header chips (optional)
        $total = (clone $manuscriptsBase)->count() + (clone $articlesBase)->count();
        $inReview = (clone $inReviewQuery)->count();
        $revision = (clone $revisionQuery)->count();
        $accepted = (clone $acceptedQuery)->count();
        $published = (clone $publishedQuery)->count();

        // Journals list (for dropdown)
        $journalIds = \App\Models\Manuscript::where('user_id', $authorId)->distinct()->pluck('journal_id')
            ->merge(\App\Models\Article::where('user_id', $authorId)->distinct()->pluck('journal_id'))
            ->filter()->unique()->values();
        $journals = \App\Models\Journal::whereIn('id', $journalIds)->get(['id', 'name', 'slug']);

        return view('authors.submissions', [
            'user' => $user,
            'type' => $type,
            'q' => $q,
            'journals' => $journals,
            'selectedJournal' => $selectedJournal,
            'unpublishedManuscripts' => $unpublishedManuscripts,
            'acceptedManuscripts' => $acceptedManuscripts,
            'publishedArticles' => $publishedArticles,
            'total' => $total,
            'inReview' => $inReview,
            'revision' => $revision,
            'accepted' => $accepted,
            'published' => $published,
        ]);
    }

    public function author_store_manuscript(Request $request)
    {
        $user = $request->user('journal_user');
        if (!$user)
            abort(401);

        $validated = $request->validate([
            'journal_id' => ['required', 'integer', 'exists:journals,id'],
            'title' => ['required', 'string', 'max:255'],
            'authors' => ['nullable', 'string', 'max:255'],
            'manuscript' => ['required', 'file', 'mimes:pdf,doc,docx', 'max:10240'], // 10MB
            'abstract' => ['nullable', 'string', 'max:5000'],
            // Optional extra fields to fill the email body like your mailto:
            'phone' => ['nullable', 'string', 'max:50'],
            'college' => ['nullable', 'string', 'max:255'],
            'address' => ['nullable', 'string', 'max:255'],
        ]);

        $journal = Journal::findOrFail($validated['journal_id']);

        $file = $validated['manuscript']; // Illuminate\Http\UploadedFile
        $base = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
        $filename = Str::slug($base) . '-' . time() . '.' . $file->getClientOriginalExtension();

        // store on public disk
        $path = $file->storeAs("manuscripts/{$journal->slug}", $filename, 'public');

        // create DB record
        $manuscript = Manuscript::create([
            'journal_id' => $journal->id,
            'user_id' => $user->getKey(),
            'title' => $validated['title'],
            'slug' => Str::slug($validated['title']) . '-' . time(),
            'file_path' => $path,
            'abstract' => $validated['abstract'] ?? null,
            'status' => 'submitted',
            'status_label' => 'Submitted',
            'authors' => $validated['authors'] ?? null,
        ]);

        // ---------- send emails directly (no queue) ----------
        try {
            // Build common pieces
            $authorName = $user->name ?? 'N/A';
            $authorEmail = $user->email ?? null;
            $phone = (string) ($validated['phone'] ?? $user->contact_number ?? 'N/A');
            $college = (string) ($validated['college'] ?? $user->college ?? 'N/A');
            $address = (string) ($validated['address'] ?? $user->address ?? 'N/A');

            // 1) Email to Chief Editor — with attachment
            $editorBody = implode("\n", [
                "Name: {$authorName}",
                "Phone: {$phone}",
                "Title: {$validated['title']}",
                "College: {$college}",
                "Address: {$address}",
                "",
                "Please find the manuscript attached below.",
                "",
                "Journal: {$journal->name}",
                "Authors: {$validated['authors']}",
                "Manuscript ID: MS-{$manuscript->id}",
            ]);

            Mail::send([], [], function (Message $message) use ($editorBody, $authorEmail, $authorName, $path, $filename, $file) {
                // $message->to('sammodtab@gmail.com')
                $message->to('chiefeditorami@parsvnath.in')
                    ->subject('New Manuscript Submission')
                    ->text($editorBody);

                // keep configured from; set a helpful reply-to for the editor
                if (!empty($authorEmail)) {
                    $message->replyTo($authorEmail, $authorName ?: null);
                }

                // attach stored file
                $message->attach(storage_path('app/public/' . $path), [
                    'as' => $filename,
                    'mime' => $file->getMimeType(),
                ]);
            });

            // 2) Acknowledgement to Author — no attachment
            if (!empty($authorEmail)) {
                $ackBody = implode("\n", [
                    "Dear {$authorName},",
                    "",
                    "Thank you for submitting your manuscript to {$journal->name}.",
                    "We’ve received it and assigned the ID: MS-{$manuscript->id}.",
                    "",
                    "Title: {$validated['title']}",
                    "Authors: {$validated['authors']}",
                    "",
                    "We’ll review your submission and get back to you.",
                    "",
                    "Regards,",
                    "{$journal->name} Editorial Office",
                ]);

                Mail::send([], [], function (Message $message) use ($authorEmail, $authorName, $journal, $ackBody) {
                    $message->to($authorEmail, $authorName ?: null)
                        ->subject("We received your manuscript – {$journal->name}")
                        ->text($ackBody);
                });
            }
        } catch (\Throwable $e) {
            Log::error('Direct manuscript emails failed: ' . $e->getMessage(), [
                'user_id' => $user->id ?? null,
                'manuscript_id' => $manuscript->id ?? null,
            ]);
        }
        // ---------- /send emails ----------


        return redirect()
            ->route('author.submissions', ['type' => 'all'])
            ->with('success', 'Manuscript submitted successfully! We have emailed the chief editor.');
    }

    public function author_submit_manuscript(Request $request)
    {
        // Auth via journal_user guard (role:author already enforced by middleware)
        $user = $request->user('journal_user');
        if (!$user)
            abort(401);

        // Optional: preselect via ?journal={slug|id}
        $selected = null;
        if ($j = trim((string) $request->query('journal', ''))) {
            $selected = Journal::where('slug', $j)->orWhere('id', $j)->first();
        }

        // Which journals to list?
        // If you want ALL journals:
        $journals = Journal::orderBy('name')->get(['id', 'name', 'slug']);

        // If you only want journals open for submission, use a scope:
        // $journals = Journal::openForSubmission()->orderBy('name')->get(['id','name','slug']);

        return view('authors.submit_manuscript', [
            'user' => $user,
            'journals' => $journals,
            'selectedJournal' => $selected, // may be null
        ]);
    }



    public function destroy(Manuscript $manuscript)
    {
        // ✅ Only the author who owns the manuscript can soft delete
        if ($manuscript->user_id !== auth('journal_user')->id()) {
            abort(403, 'Unauthorized action.');
        }

        $manuscript->delete(); // soft delete
        return back()->with('success', 'Manuscript moved to trash.');
    }

    public function restore($id)
    {
        $manuscript = Manuscript::onlyTrashed()->findOrFail($id);

        // ✅ Only the original author can restore
        if ($manuscript->user_id !== auth('journal_user')->id()) {
            abort(403, 'Unauthorized action.');
        }

        $manuscript->restore();
        return back()->with('success', 'Manuscript restored.');
    }

    public function forceDelete($id)
    {
        $manuscript = Manuscript::withTrashed()->findOrFail($id);

        // ✅ Only editors/chief-editors/admins can permanently delete
        $user = auth('journal_user')->user();
        if (!in_array($user->role, ['editor', 'chief-editor', 'admin'])) {
            abort(403, 'Unauthorized action.');
        }

        // (Optional) cleanup files when force deleting
        // if ($manuscript->file_path && \Storage::disk('public')->exists($manuscript->file_path)) {
        //     \Storage::disk('public')->delete($manuscript->file_path);
        // }

        $manuscript->forceDelete();
        return back()->with('success', 'Manuscript permanently deleted.');
    }


    public function show_user_profile(Request $request)
    {
        $user = $request->user('journal_user');
        if (!$user)
            abort(401);

        return view('authors.profile', [
            'journal' => $user->journal,
            'user' => $user,
        ]);
    }

    public function edit_profile(Request $request)
    {
        $user = $request->user('journal_user');
        if (!$user)
            abort(401);

        return view('authors.edit_profile', [
            'journal' => $user->journal,
            'user' => $user,
        ]);
    }

    public function update_profile(Request $request)
    {
        $user = $request->user('journal_user');
        if (!$user)
            abort(401);

        $request->validate([
            'name' => 'required|string|max:255',
            'college' => 'nullable|string|max:255',
            'contact_number' => ['nullable', 'regex:/^[6-9]\d{9}$/'],
            'address' => 'nullable|string|max:500',
            // bump to 512 KB while testing; later change to max:200
            'profile_path' => 'nullable|image|mimes:jpeg,png,jpg|max:512',
        ]);

        // Update simple fields
        $user->name = $request->name;
        $user->college = $request->college;
        $user->contact_number = $request->contact_number;
        $user->address = $request->address;

        // Handle new photo
        if ($request->hasFile('profile_path')) {
            $file = $request->file('profile_path');

            if (!$file->isValid()) {
                Log::error('Profile upload invalid', ['error' => $file->getError()]);
                return back()->withErrors(['profile_path' => 'Upload failed. Try another image.'])->withInput();
            }

            $filename = Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME))
                . '-' . time() . '.jpg'; // normalize to jpg

            // storage/app/public/profile_picture/{journalSlug}/...
            $storedPath = $file->storeAs("profile_picture", $filename, 'public');

            if (!$storedPath) {
                Log::error('Profile image store failed');
                return back()->withErrors(['profile_path' => 'Could not save the image.'])->withInput();
            }

            // delete old photo if present
            if (!empty($user->profile_path) && Storage::disk('public')->exists($user->profile_path)) {
                Storage::disk('public')->delete($user->profile_path);
            }

            $user->profile_path = $storedPath; // e.g. profile_picture/amit/abc-123.jpg
            Log::info('Profile image stored', ['path' => $storedPath]);
        }

        $user->save();

        return redirect()
            ->route('author.user.profile')
            ->with('success', 'Profile updated successfully!');
    }
}
