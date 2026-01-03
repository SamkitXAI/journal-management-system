<?php

namespace App\Http\Controllers;

use App\Models\Journal;
use App\Models\SectionType;

class JournalLandingController extends Controller
{
    public function show($slug)
    {
        // Load journal with its current issue, category, and custom pages
        $journal = Journal::with([
            'discipline.category',
            'pages',
            'issues' => function ($q) {
                $q->where('is_current', true);
            },
        ])->where('slug', $slug)->firstOrFail();

        // Fetch current issue (should only be one due to is_current filter)
        $currentIssue = $journal->issues->first();

        $articlesBySection = collect();
        $sectionTypes = collect();

        if ($currentIssue) {
            // Load articles with section type
            $articles = $currentIssue->articles()
                ->where('status', 'published')
                ->whereNotNull('thumb_path')
                ->with('sectionType')
                ->orderBy('priority') // Article display order
                ->get();

            // Group articles by section_type_id
            $articlesBySection = $articles->groupBy('section_type_id');

            // Get used section types sorted by priority
            $sectionTypes = SectionType::whereIn('id', $articlesBySection->keys())
                ->orderBy('priority')
                ->get();
        }

        return view('journals.landing', compact('journal', 'currentIssue', 'articlesBySection', 'sectionTypes'));
    }
}
