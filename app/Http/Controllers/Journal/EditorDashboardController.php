<?php

namespace App\Http\Controllers\Journal;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Issue;
use App\Models\Manuscript;
use App\Models\SectionType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Mail\Message;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\File;
use Illuminate\Validation\Rule;
use Carbon\Carbon;

class EditorDashboardController extends Controller
{
    /**
     * Display the main editor dashboard with statistics and paginated recent submissions.
     */
    public function index(Request $request, $journalSlug)
    {
        $user = Auth::guard('journal_user')->user();

        if ($user->journal->slug !== $journalSlug) {
            abort(403, 'Unauthorized access to this journal.');
        }

        // Get the number of items per page from the request, default to 10
        $perPage = $request->input('per_page', 10);

        // Fetch paginated manuscripts for the main table
        $manuscripts = Manuscript::where('journal_id', $user->journal_id)
            ->with(['author', 'sectionType'])
            ->latest()
            ->paginate($perPage);

        // Fetch statistics efficiently
        $stats = Manuscript::where('journal_id', $user->journal_id)
            ->select('status', DB::raw('count(*) as total'))
            ->groupBy('status')
            ->get()
            ->pluck('total', 'status');

        $stats['total'] = $stats->sum();


        return view('journals.editors.dashboard', [
            'journal' => $user->journal,
            'user' => $user,
            'manuscripts' => $manuscripts,
            'stats' => $stats,
            'pageTitle' => 'Recent Submissions'
        ]);
    }

    /**
     * Display a filtered list of manuscripts based on their status with pagination.
     */
    public function listByStatus(Request $request, $journalSlug, $status)
    {
        $user = Auth::guard('journal_user')->user();
        if ($user->journal->slug !== $journalSlug) {
            abort(403, 'Unauthorized access to this journal.');
        }

        $validStatuses = ['submitted', 'under_review', 'accepted', 'rejected', 'published', 'all'];
        if (!in_array($status, $validStatuses)) {
            abort(404);
        }

        // Get the number of items per page from the request, default to 10
        $perPage = $request->input('per_page', 10);

        $manuscriptQuery = Manuscript::where('journal_id', $user->journal_id);

        if ($status === 'all') {
            $pageTitle = 'All Submissions';
        } else {
            $manuscriptQuery->where('status', $status);
            $pageTitle = Str::of($status)->replace('_', ' ')->title() . ' Manuscripts';
        }

        $manuscripts = $manuscriptQuery->with(['author', 'sectionType'])->latest()->paginate($perPage);

        // Fetch statistics efficiently
        $stats = Manuscript::where('journal_id', $user->journal_id)
            ->select('status', DB::raw('count(*) as total'))
            ->groupBy('status')
            ->get()
            ->pluck('total', 'status');

        $stats['total'] = $stats->sum();

        // Using the main dashboard view for consistency
        return view('journals.editors.dashboard', [
            'journal' => $user->journal,
            'user' => $user,
            'manuscripts' => $manuscripts,
            'stats' => $stats,
            'pageTitle' => $pageTitle,
        ]);
    }

    /**
     * Update the status of a given manuscript.
     */
    public function updateStatus(Request $request, string $journalSlug, int $id)
    {
        $user = Auth::guard('journal_user')->user();
        if (!$user || $user->journal->slug !== $journalSlug) {
            abort(403, 'Unauthorized access to this journal.');
        }

        // Validate the requested status
        $validated = $request->validate([
            'status' => ['required', Rule::in(['submitted', 'under_review', 'accepted', 'rejected', 'published'])],
        ]);
        $newStatus = $validated['status'];

        // Fetch manuscript in the same journal
        $manuscript = Manuscript::where('journal_id', $user->journal_id)->findOrFail($id);

        // Hard lock if already published
        if ($manuscript->status === 'published' && $newStatus !== 'published') {
            return back()->withErrors(['status' => 'Published manuscripts cannot be modified.']);
        }

        // If no real change, just return
        if ($manuscript->status === $newStatus) {
            return back()->with('info', 'No change in status.');
        }

        $oldStatus = $manuscript->status;
        $manuscript->status = $newStatus;
        $manuscript->save();

        // ---------- Email on specific status changes ----------
        $mailSent = false;
        $shouldNotify = in_array($newStatus, ['accepted', 'under_review', 'rejected', 'published'], true);

        if ($shouldNotify) {
            try {
                // recipient = main author
                $author = $manuscript->author; // ensure relation exists
                $toEmail = $author->email ?? null;
                $toName  = $author->name  ?? null;

                if ($toEmail) {
                    // Build subject/body
                    $journalName = $user->journal->name ?? 'Our Journal';
                    $msId        = 'MS-' . $manuscript->id;
                    $title       = $manuscript->title ?? 'Untitled Manuscript';

                    switch ($newStatus) {
                        case 'under_review':
                            $subject = "Parsvnath: Manuscript is under review – {$journalName}";
                            $body = <<<TXT
Dear {$toName},

Your manuscript ({$msId}) titled "{$title}" has moved to Under Review.

We will reach out with the next update. Thank you for your patience.

Regards,
{$journalName} Editorial Office
TXT;
                            break;

                        case 'accepted':
                            $subject = "Parsvnath: Manuscript is accepted – {$journalName}";
                            $body = <<<TXT
Dear {$toName},

Congratulations! Your manuscript ({$msId}) titled "{$title}" has been Accepted for Review.

Our team will contact you with the next steps (copyediting, proofs, payments if applicable).

Regards,
{$journalName} Editorial Office
TXT;
                            break;

                        case 'rejected':
                            $subject = "Parsvnath: Manuscript Rejected – {$journalName}";
                            $body = <<<TXT
Dear {$toName},

We regret to inform you that your manuscript ({$msId}) titled "{$title}" has been Rejected.

Thank you for considering {$journalName}. We encourage you to submit future work.

Regards,
{$journalName} Editorial Office
TXT;
                            break;

                        default: // 'published'
                            $subject = "Parsvnath: Manuscript published: {$msId} – {$journalName}";
                            $body = <<<TXT
Dear {$toName},

We are pleased to inform you that your manuscript ({$msId}) titled "{$title}" has been Published.

Thank you for publishing with {$journalName}.

Regards,
{$journalName} Editorial Office
TXT;
                            break;
                    }

                    // Send immediately (no queue)
                    Mail::send([], [], function (Message $message) use ($toEmail, $toName, $subject, $body) {
                        $message->to($toEmail, $toName ?: null)
                            ->subject($subject)
                            ->text($body);
                    });

                    $mailSent = true;
                } else {
                    Log::warning('Author email missing for manuscript status change', [
                        'manuscript_id' => $manuscript->id,
                    ]);
                }
            } catch (\Throwable $e) {
                Log::error('Status-change email failed: ' . $e->getMessage(), [
                    'manuscript_id' => $manuscript->id,
                    'new_status'    => $newStatus,
                ]);
            }
        }

        return back()->with([
            'success' => 'Submission status updated successfully.',
            'mail_ok' => $mailSent,
            'mail_msg' => $mailSent ? 'Email sent to author.' : 'Email could not be sent.',
        ]);
    }

    public function submit_article(Request $request, $journalSlug)
    {
        $user = Auth::guard('journal_user')->user();
        if ($user->journal->slug !== $journalSlug) {
            abort(403, 'You do not have access to this journal.');
        }

        // issues already fetched previously
        $issues = $user->journal->issues()->orderBy('published_at', 'desc')->get();

        // fetch section types for the dropdown
        $sectionTypes = SectionType::where('is_active', true)
            ->orderBy('priority')      // nice order in UI
            ->orderBy('name')
            ->get(['id', 'name']);

        return view('journals.editors.submit_article', [
            'user'          => $user,
            'journal'       => $user->journal,
            'issues'        => $issues,
            'sectionTypes'  => $sectionTypes,
        ]);
    }

    public function show_issues(Request $request, $journalSlug)
    {
        $user = Auth::guard('journal_user')->user();
        if ($user->journal->slug !== $journalSlug) {
            abort(403, 'You do not have access to this journal.');
        }

        $issues = $user->journal->issues()
            // total articles in the issue
            ->withCount('articles')
            // (optional) only published articles in the issue
            ->withCount(['articles as published_articles_count' => function ($q) {
                $q->where('status', 'published');
            }])
            ->orderByDesc('published_at')
            ->paginate(10);

        return view('journals.editors.issues', [
            'user'     => $user,
            'journal'  => $user->journal,
            'issues'   => $issues,
            'pageTitle' => 'Journal Issues',
        ]);
    }

    public function show_curissue(Request $request, string $journalSlug)
    {
        $user = Auth::guard('journal_user')->user();

        // Gate: only the editor of this journal can view
        if ($user->journal->slug !== $journalSlug) {
            abort(403, 'You do not have access to this journal.');
        }

        $journal = $user->journal;

        // Find the "current" issue:
        // 1) Prefer an explicit is_current flag
        // 2) Fallback to the most recent published_at
        $currentIssue = $journal->issues()
            ->where('is_current', true)
            ->latest('published_at')
            ->first();

        if (!$currentIssue) {
            $currentIssue = $journal->issues()
                ->latest('published_at')
                ->first();
        }

        if (!$currentIssue) {
            // No issues exist yet
            return view('journals.editors.issue_articles', [
                'user'         => $user,
                'journal'      => $journal,
                'issue'        => null,
                'articles'     => collect(),   // empty
                'sectionTypes' => collect(),   // empty
                'pageTitle'    => 'Current Issue Articles',
            ]);
        }

        // Filters (optional)
        $sectionTypeId = $request->integer('section_type_id');
        $status        = $request->string('status')->toString();
        $q             = $request->string('q')->toString();

        $articlesQuery = \App\Models\Article::query()
            ->where('issue_id', $currentIssue->id)
            ->with('sectionType')
            ->orderBy('priority')
            ->orderBy('start_page');

        if ($sectionTypeId) {
            $articlesQuery->where('section_type_id', $sectionTypeId);
        }
        if ($status) {
            $articlesQuery->where('status', $status); // e.g. 'published'
        }
        if ($q) {
            $articlesQuery->where(function ($sub) use ($q) {
                $sub->where('title', 'like', "%{$q}%")
                    ->orWhere('authors', 'like', "%{$q}%");
            });
        }

        $articles = $articlesQuery->paginate(20)->withQueryString();

        // For the section filter dropdown
        $sectionTypes = \App\Models\SectionType::orderBy('name')->get();

        return view('journals.editors.cur_issue_articles', [
            'user'         => $user,
            'journal'      => $journal,
            'issue'        => $currentIssue,            // <- the current issue
            'articles'     => $articles,                // <- only its articles
            'sectionTypes' => $sectionTypes,
            'pageTitle'    => 'Current Issue Articles',
        ]);
    }



    public function show_issue_articles(Request $request, string $journalSlug, Issue $issue)
    {
        $user = Auth::guard('journal_user')->user();

        if ($user->journal->slug !== $journalSlug) {
            abort(403, 'You do not have access to this journal.');
        }
        if ($issue->journal_id !== $user->journal_id) {
            abort(404);
        }

        // Filters
        $sectionTypeId = $request->integer('section_type_id');
        $status = $request->string('status')->toString();
        $q = $request->string('q')->toString();

        $articlesQuery = Article::query()
            ->where('issue_id', $issue->id)
            ->with('sectionType')
            ->orderBy('priority')
            ->orderBy('start_page');

        if ($sectionTypeId) $articlesQuery->where('section_type_id', $sectionTypeId);
        if ($status)        $articlesQuery->where('status', $status);
        if ($q) {
            $articlesQuery->where(function ($sub) use ($q) {
                $sub->where('title', 'like', "%{$q}%")
                    ->orWhere('authors', 'like', "%{$q}%");
            });
        }

        $articles = $articlesQuery->paginate(20)->withQueryString();
        $sectionTypes = SectionType::orderBy('name')->get();

        return view('journals.editors.issue_articles', [
            'user' => $user,
            'journal' => $user->journal,
            'issue' => $issue,
            'articles' => $articles,
            'sectionTypes' => $sectionTypes,
            'pageTitle' => 'Articles in Issue'
        ]);
    }


    public function store_article(Request $request, $journalSlug)
    {
        $user = Auth::guard('journal_user')->user();
        if (!$user || $user->journal->slug !== $journalSlug) {
            abort(403, 'You do not have access to this journal.');
        }

        // Validate
        $validated = $request->validate([
            'title'            => 'required|string|max:500',
            'authors'          => 'required|string|max:1000',
            'issue_id'         => 'required|integer|exists:issues,id',
            'section_type_id'  => 'required|integer|exists:section_types,id',
            'article'          => 'required|file|mimes:pdf|max:2048',
            'published_at'     => 'nullable|date',
            // 'cover_image'    => 'nullable|image|mimes:jpeg,png,webp|max:1024',
        ]);

        // Ensure the issue is from same journal
        $issue = Issue::where('id', $validated['issue_id'])
            ->where('journal_id', $user->journal_id)
            ->firstOrFail();

        // Safe, unique slug
        $cleanTitle = preg_replace('/[\/\\\\#%\?\*\:\|"<>\.]+/u', ' ', $validated['title']);
        $baseSlug   = Str::slug($cleanTitle, '-');
        $slug       = $this->uniqueArticleSlug($baseSlug === '' ? 'article' : $baseSlug, $user->journal_id);

        // Target dir: public/assets/uploads/journals/{journalSlug}/{volume}/{issue}
        $journalSlugReal = $user->journal->slug;
        $volume          = $issue->volume;
        $issueNumber     = $issue->issue_number;

        $absoluteDir = public_path("assets/uploads/journals/{$journalSlugReal}/{$volume}/{$issueNumber}");
        if (!File::exists($absoluteDir)) {
            File::makeDirectory($absoluteDir, 0755, true);
        }

        $movedFiles = [];

        try {
            DB::beginTransaction();

            // --- PDF (collision-proof) ---
            $pdfFile     = $request->file('article');
            $pdfFilename = $this->uniqueFilename($absoluteDir, $slug, 'pdf');
            $pdfFile->move($absoluteDir, $pdfFilename);
            $movedFiles[] = $absoluteDir . DIRECTORY_SEPARATOR . $pdfFilename;

            $pdfPath = "/assets/uploads/journals/{$journalSlugReal}/{$volume}/{$issueNumber}/{$pdfFilename}";

            // --- Cover image (optional, collision-proof) ---
            $thumbPath = null;
            if ($request->hasFile('cover_image')) {
                $imgFile = $request->file('cover_image');
                $ext = strtolower($imgFile->extension());
                if ($ext === 'jpeg') $ext = 'jpg';

                $imgFilename = $this->uniqueFilename($absoluteDir, $slug . '_thumb', $ext);
                $imgFile->move($absoluteDir, $imgFilename);
                $movedFiles[] = $absoluteDir . DIRECTORY_SEPARATOR . $imgFilename;

                $thumbPath = "/assets/uploads/journals/{$journalSlugReal}/{$volume}/{$issueNumber}/{$imgFilename}";
            }

            // --- Create record ---
            $article = Article::create([
                'journal_id'      => $user->journal_id,
                'user_id'         => $user->id ?? null,
                'issue_id'        => $issue->id,
                'section_type_id' => $validated['section_type_id'],
                'title'           => $validated['title'],
                'slug'            => $slug,
                'authors'         => $validated['authors'],
                'pdf_path'        => $pdfPath,
                'thumb_path'      => $thumbPath,
                'status'          => 'published',
                'status_label'    => 'published',
                'access_type'     => 'full',
                'is_paid'         => 0,
                'published_at'    => $request->filled('published_at') ? Carbon::parse($request->published_at) : now(),
            ]);

            DB::commit();

            // ✅ Redirect to the submit form with success message
            return redirect()
                ->route('editor.submit.article', ['journalSlug' => $journalSlug])
                ->with('success', "Article “{$article->title}” published.");
        } catch (\Throwable $e) {
            DB::rollBack();

            // Cleanup any files already moved
            foreach ($movedFiles as $path) {
                if (File::exists($path)) {
                    @File::delete($path);
                }
            }

            // ⛔ Redirect back to the submit form with error + old input
            return redirect()
                ->route('editor.submit.article', ['journalSlug' => $journalSlug])
                ->withInput()
                ->with('error', 'Failed to publish article: ' . $e->getMessage());
        }
    }

    public function edit_article(Request $request, string $journalSlug, Article $article)
    {
        $user = Auth::guard('journal_user')->user();
        if (!$user || $user->journal->slug !== $journalSlug || $article->journal_id !== $user->journal_id) {
            abort(403, 'You do not have access to this journal.');
        }

        // Issues for dropdown
        $issuesAll = $user->journal->issues()
            ->orderByDesc('published_at')
            ->get(['id', 'volume', 'issue_number', 'published_at']);

        // Section types for dropdown
        $sectionTypes = SectionType::orderBy('priority')->orderBy('name')->get(['id', 'name']);

        return view('journals.editors.article_edit', [
            'user'         => $user,
            'journal'      => $user->journal,
            'article'      => $article,
            'issuesAll'    => $issuesAll,
            'sectionTypes' => $sectionTypes,
            'pageTitle'    => 'Edit Article',
        ]);
    }

    public function update_article(Request $request, string $journalSlug, Article $article)
    {
        $user = Auth::guard('journal_user')->user();
        if (!$user || $user->journal->slug !== $journalSlug || $article->journal_id !== $user->journal_id) {
            abort(403, 'You do not have access to this journal.');
        }

        $validated = $request->validate([
            'issue_id'        => ['required', 'integer', Rule::exists('issues', 'id')->where('journal_id', $user->journal_id)],
            'section_type_id' => ['required', 'integer', Rule::exists('section_types', 'id')],
            'title'           => ['required', 'string', 'max:255'],
            'authors'         => ['required', 'string', 'max:1000'],
            'published_at'    => ['nullable', 'date'],
            'article'         => ['nullable', 'file', 'mimes:pdf', 'max:2048'],
            'cover_image'     => ['nullable', 'image', 'mimes:jpeg,png,webp', 'max:1024'],
            'remove_cover'    => ['sometimes', 'boolean'],   // <- NEW
        ]);

        // Ensure the issue belongs to this journal
        $issue = Issue::where('id', $validated['issue_id'])
            ->where('journal_id', $user->journal_id)
            ->firstOrFail();

        $journalSlugReal = $user->journal->slug;
        $volume          = $issue->volume;
        $issueNumber     = $issue->issue_number;

        $absoluteDir = public_path("assets/uploads/journals/{$journalSlugReal}/{$volume}/{$issueNumber}");
        if (!File::exists($absoluteDir)) {
            File::makeDirectory($absoluteDir, 0755, true);
        }

        $oldThumb = $article->thumb_path; // keep to delete later if needed

        try {
            DB::beginTransaction();

            // Base fields
            $article->issue_id        = $issue->id;
            $article->section_type_id = (int) $validated['section_type_id'];
            $article->title           = $validated['title'];
            $article->authors         = $validated['authors'];
            if ($request->filled('published_at')) {
                $article->published_at = Carbon::parse($validated['published_at']);
            }

            // Replace PDF if provided
            if ($request->hasFile('article')) {
                $pdfFile     = $request->file('article');
                $pdfFilename = $this->uniqueFilename($absoluteDir, $article->slug, 'pdf');
                $pdfFile->move($absoluteDir, $pdfFilename);
                $article->pdf_path = "/assets/uploads/journals/{$journalSlugReal}/{$volume}/{$issueNumber}/{$pdfFilename}";
            }

            $wantsRemove = $request->boolean('remove_cover');
            $hasNewImage = $request->hasFile('cover_image');

            // Remove cover only (no new upload)
            if ($wantsRemove && !$hasNewImage) {
                if ($oldThumb && File::exists(public_path($oldThumb))) {
                    @File::delete(public_path($oldThumb));
                }
                $article->thumb_path = null;
            }

            // New image provided (replace or add)
            if ($hasNewImage) {
                $imgFile = $request->file('cover_image');
                $ext     = strtolower($imgFile->extension());
                if ($ext === 'jpeg') $ext = 'jpg';

                $imgFilename = $this->uniqueFilename($absoluteDir, $article->slug . '_thumb', $ext);
                $imgFile->move($absoluteDir, $imgFilename);

                $article->thumb_path = "/assets/uploads/journals/{$journalSlugReal}/{$volume}/{$issueNumber}/{$imgFilename}";

                // delete old file if existed
                if ($oldThumb && File::exists(public_path($oldThumb))) {
                    @File::delete(public_path($oldThumb));
                }
            }

            $article->save();
            DB::commit();

            return redirect()->back()->with('success', 'Article updated.');
        } catch (\Throwable $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Update failed: ' . $e->getMessage())->withInput();
        }
    }


    /**
     * Make slug unique within a journal.
     */
    protected function uniqueArticleSlug(string $baseSlug, int $journalId): string
    {
        $slug = $baseSlug;
        if (!Article::where('journal_id', $journalId)->where('slug', $slug)->exists()) {
            return $slug;
        }
        $i = 2;
        while (Article::where('journal_id', $journalId)->where('slug', "{$baseSlug}-{$i}")->exists()) {
            $i++;
        }
        return "{$baseSlug}-{$i}";
    }

    /**
     * Build a safe filename: trims base so that "base[-N].ext" <= 255 bytes,
     * and appends -2, -3, ... until it doesn't exist in $dir.
     */
    protected function uniqueFilename(string $dir, string $base, string $ext): string
    {
        $ext = ltrim(strtolower($ext), '.');       // e.g. 'pdf'
        $base = preg_replace('/[^a-z0-9\-]+/i', '-', $base); // harden just in case
        $base = trim($base, '-');

        // Max filename bytes on most Linux FS for a single path component
        $MAX = 255;

        // Helper to trim base so that final "base + suffix + . + ext" fits into 255
        $fit = function (string $b, string $suffix = '') use ($ext, $MAX): string {
            $overhead = 1 + strlen($ext); // ".ext"
            $room = $MAX - $overhead - strlen($suffix);
            if ($room < 1) {
                // pathological case, but keep at least 1 char
                $room = 1;
            }
            if (strlen($b) > $room) {
                $b = substr($b, 0, $room);
                $b = rtrim($b, '-'); // avoid trailing dash if we cut mid-dash
                if ($b === '') $b = 'f'; // fallback if got trimmed to empty
            }
            return $b;
        };

        // Try without numeric suffix first
        $name = $fit($base) . '.' . $ext;
        if (!\Illuminate\Support\Facades\File::exists($dir . DIRECTORY_SEPARATOR . $name)) {
            return $name;
        }

        // Then with -2, -3, ...
        $i = 2;
        while (true) {
            $suffix = '-' . $i;
            $trimmed = $fit($base, $suffix);
            $name = $trimmed . $suffix . '.' . $ext;

            if (!\Illuminate\Support\Facades\File::exists($dir . DIRECTORY_SEPARATOR . $name)) {
                return $name;
            }
            $i++;
            // (no hard upper bound: the loop will end once a free name is found)
        }
    }




    // ... your other methods like show_user_profile
}
