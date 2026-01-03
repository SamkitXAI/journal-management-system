<?php

namespace App\Http\Controllers;

use App\Models\Journal;
use App\Models\SectionType;
use App\Models\Issue;

class JournalIssueController extends Controller
{
    public function issues_show($journalSlug)
    {
        $year = request()->query('year');

        // Load journal and related data
        $journal = Journal::with(['discipline.category', 'pages'])
            ->where('slug', $journalSlug)
            ->firstOrFail();

        // Fetch all distinct issue years for the dropdown
        $availableYears = $journal->issues()
            ->selectRaw('YEAR(published_at) as year')
            ->distinct()
            ->orderByDesc('year')
            ->pluck('year');

        // If year not provided, fall back to the year of the current issue
        if (!$year) {
            $currentIssue = $journal->issues()->where('is_current', true)->first();
            $year = $currentIssue ? \Carbon\Carbon::parse($currentIssue->published_at)->year : $availableYears->first();
        }

        // Fetch all issues for the selected year
        $issues = $journal->issues()
            ->whereYear('published_at', $year)
            ->whereNot('is_current', 1)
            ->withCount(['articles' => function ($q) {
                $q->where('status', 'published');
            }])
            ->orderBy('published_at', 'asc')
            ->get();

        return view('journals.previous_issues', compact('journal', 'issues', 'year', 'availableYears'));
    }


    public function issue_show($journalSlug, $issueSlug)
    {
        // Load journal
        $journal = Journal::with('discipline.category', 'pages')
            ->where('slug', $journalSlug)
            ->firstOrFail();

        // Load issue by slug and ensure it belongs to the journal
        $issue = Issue::where('slug', $issueSlug)
            ->where('journal_id', $journal->id)
            ->firstOrFail();

        // Load published articles and group by section
        $articles = $issue->articles()
            ->where('status', 'published')
            ->with('sectionType')
            ->orderBy('priority') // optional: controls display order
            ->get();

        $articlesBySection = $articles->groupBy('section_type_id');

        // Load only used section types, sorted by priority
        $sectionTypes = SectionType::whereIn('id', $articlesBySection->keys())
            ->orderBy('priority')
            ->get();

        return view('journals.issue', compact(
            'journal',
            'issue',
            'articlesBySection',
            'sectionTypes'
        ));
    }
}
