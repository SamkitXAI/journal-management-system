<?php

namespace App\Http\Controllers\Journal;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Mail\Message;
use Illuminate\Support\Facades\Notification;
use App\Models\Article;
use App\Models\Journal;
use App\Models\Manuscript;
use App\Models\JournalUser;

class AuthorDashboardController extends Controller
{

    public function show_user_profile($journalSlug)
    {
        $user = Auth::guard('journal_user')->user();

        if ($user->journal->slug !== $journalSlug) {
            abort(403, 'Unauthorized access to this journal.');
        }

        return view('journals.authors.profile', [
            'journal' => $user->journal,
            'user' => $user,
        ]);
    }


    public function index(Request $request, $journalSlug)
    {
        $user = Auth::guard('journal_user')->user();

        if ($user->role !== 'author') {
            abort(403, 'Unauthorized. Only authors can access this dashboard.');
        }

        if ($user->journal->slug !== $journalSlug) {
            abort(403, 'You do not have access to this journal.');
        }

        $journal = $user->journal;

        // Base builders
        $manuscriptsBase = Manuscript::where('journal_id', $journal->id)
            ->where('user_id', $user->id);

        // 1) In-progress / Unpublished (exclude accepted/published)
        $unpublishedManuscripts = (clone $manuscriptsBase)
            ->whereNotIn('status', ['accepted', 'published'])
            ->latest()
            ->paginate(10, ['*'], 'manuscripts');

        // 2) Accepted (still manuscripts)
        $acceptedManuscripts = (clone $manuscriptsBase)
            ->where('status', 'accepted')
            ->latest()
            ->paginate(10, ['*'], 'accepted');

        // 3) Published (articles)
        $publishedArticles = Article::where('journal_id', $journal->id)
            ->where('user_id', $user->id)
            ->where(function ($q) {
                $q->where('status', 'published')
                    ->orWhere('status_label', 'Published');
            })
            ->latest()
            ->paginate(10, ['*'], 'articles');

        // Metrics (use queries, not paginated collections)
        $total = (clone $manuscriptsBase)->count()
            + Article::where('journal_id', $journal->id)->where('user_id', $user->id)->count();

        $inReview = (clone $manuscriptsBase)->where('status', 'under_review')->count();

        $revision = (clone $manuscriptsBase)
            ->where(function ($q) {
                $q->where('status', 'revision_required')
                    ->orWhere('status_label', 'Revision Required');
            })->count();

        $accepted = (clone $manuscriptsBase)->where('status', 'accepted')->count();

        return view('journals.authors.dashboard', [
            'user' => $user,
            'journal' => $journal,
            'unpublishedManuscripts' => $unpublishedManuscripts,
            'acceptedManuscripts' => $acceptedManuscripts,
            'publishedArticles' => $publishedArticles,
            'total' => $total,
            'inReview' => $inReview,
            'revision' => $revision,
            'accepted' => $accepted,
        ]);
    }


    public function submissions(Request $request, $journalSlug)
    {
        $user = Auth::guard('journal_user')->user();

        if ($user->role !== 'author') {
            abort(403, 'Unauthorized. Only authors can access this dashboard.');
        }

        if ($user->journal->slug !== $journalSlug) {
            abort(403, 'You do not have access to this journal.');
        }

        $manuscripts = Manuscript::where('journal_id', $user->journal_id)
            ->where('user_id', $user->id)
            ->latest()
            ->get();

        return view('journals.authors.submissions', [
            'user' => $user,
            'journal' => $user->journal,
            'manuscripts' => $manuscripts
        ]);
    }

    public function submit_article(Request $request, $journalSlug)
    {
        $user = Auth::guard('journal_user')->user();

        if ($user->role !== 'author') {
            abort(403, 'Unauthorized. Only authors can access this dashboard.');
        }

        if ($user->journal->slug !== $journalSlug) {
            abort(403, 'You do not have access to this journal.');
        }

        return view('journals.authors.submit_article', [
            'user' => $user,
            'journal' => $user->journal
        ]);
    }

    public function store_article(Request $request, $journalSlug)
    {
        $validated = $request->validate([
            'title'      => 'required|string|max:255',
            'authors'    => 'required|string|max:255',
            'manuscript' => 'required|file|mimes:pdf,doc,docx|max:10240',
            'abstract'   => 'nullable|string|max:5000',
            'phone'      => 'nullable|string|max:30',
            'college'    => 'nullable|string|max:255',
            'address'    => 'nullable|string|max:500',
        ]);

        $journal = Journal::where('slug', $journalSlug)->firstOrFail();
        /** @var \App\Models\JournalUser $user */
        $user = auth('journal_user')->user();

        $file = $request->file('manuscript');
        $filename = Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME))
            . '-' . time() . '.' . $file->getClientOriginalExtension();
        $path = $file->storeAs("manuscripts/{$journal->slug}", $filename, 'public');

        $manuscript = Manuscript::create([
            'journal_id'   => $journal->id,
            'user_id'      => $user->id,
            'title'        => $validated['title'],
            'slug'         => Str::slug($validated['title']) . '-' . time(),
            'file_path'    => $path,
            'abstract'     => $validated['abstract'] ?? null,
            'authors'      => $validated['authors'],
            'status'       => 'submitted',
            'status_label' => 'Submitted',
        ]);

        // ---------- send emails directly (no queue) ----------
        try {
            // Build common pieces
            $authorName  = $user->name ?? 'N/A';
            $authorEmail = $user->email ?? null;
            $phone       = (string)($validated['phone']   ?? $user->contact_number ?? 'N/A');
            $college     = (string)($validated['college'] ?? $user->college ?? 'N/A');
            $address     = (string)($validated['address'] ?? $user->address ?? 'N/A');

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
                $message->to('chiefeditorami@parsvnath.in')
                    ->subject('Manuscript Submission')
                    ->text($editorBody);

                // keep configured from; set a helpful reply-to for the editor
                if (!empty($authorEmail)) {
                    $message->replyTo($authorEmail, $authorName ?: null);
                }

                // attach stored file
                $message->attach(storage_path('app/public/' . $path), [
                    'as'   => $filename,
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
                'user_id'       => $user->id ?? null,
                'manuscript_id' => $manuscript->id ?? null,
            ]);
        }
        // ---------- /send emails ----------

        return redirect()
            ->route('journal.submission', $journalSlug)
            ->with('message', 'Manuscript submitted successfully!');
    }



    public function edit_profile($journalSlug)
    {
        $user = Auth::guard('journal_user')->user();

        if ($user->journal->slug !== $journalSlug) {
            abort(403, 'Unauthorized access to this journal.');
        }

        return view('journals.authors.edit_profile', [
            'journal' => $user->journal,
            'user' => $user,
        ]);
    }

    public function update_profile(Request $request, $journalSlug)
    {
        $user = Auth::guard('journal_user')->user();

        if ($user->journal->slug !== $journalSlug) {
            abort(403, 'Unauthorized access to this journal.');
        }

        $request->validate([
            'name'            => 'required|string|max:255',
            'college'         => 'nullable|string|max:255',
            'contact_number'  => ['nullable', 'regex:/^[6-9]\d{9}$/'],
            'address'         => 'nullable|string|max:500',
            // bump to 512 KB while testing; later change to max:200
            'profile_path'    => 'nullable|image|mimes:jpeg,png,jpg|max:512',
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
            $storedPath = $file->storeAs("profile_picture/{$journalSlug}", $filename, 'public');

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
            ->route('author.user.profile', $journalSlug)
            ->with('success', 'Profile updated successfully!');
    }
}
