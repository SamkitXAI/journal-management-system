<?php

namespace App\Http\Controllers;

use App\Models\Journal;
use App\Models\SectionType;
use App\Models\Article; // Make sure to import the Article model

class CurrentIssueController extends Controller
{
    public function cur_issue_show($slug)
    {
        // Get journal and its current issue
        $journal = Journal::where('slug', $slug)
            ->with(['issues' => function ($query) {
                $query->where('is_current', true);
            }])
            ->firstOrFail();

        $currentIssue = $journal->issues->first();

        $articlesBySection = collect();
        $sectionTypes = collect();

        if ($currentIssue) {
            // Final attempt: Querying the Article model directly to bypass any relationship issues.
            $articles = Article::where('issue_id', $currentIssue->id)
                ->where('status', 'published')
                ->with('sectionType')
                ->orderBy('priority')
                ->get();

            $articlesBySection = $articles->groupBy('section_type_id');

            // Only fetch the section types used in this issue
            $sectionTypes = SectionType::whereIn('id', $articlesBySection->keys())
                ->orderBy('priority')
                ->get();
        }

        return view('journals.current-issue', compact(
            'journal',
            'currentIssue',
            'articlesBySection',
            'sectionTypes'
        ));
    }
}
