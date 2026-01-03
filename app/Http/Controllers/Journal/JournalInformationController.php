<?php

namespace App\Http\Controllers\Journal;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Journal;
use App\Models\EditorType;
use App\Models\JournalPage;

class JournalInformationController extends Controller
{
    public function journals_info(Request $request, $journalSlug)
    {
        $journal = Journal::where('slug', $journalSlug)->firstOrFail();

        // Explicitly fetch only active pages
        $pages = JournalPage::where('journal_id', $journal->id)
            ->where('status', '1')
            ->orderBy('sort_order', 'asc')
            ->get();

        $editorTypes = EditorType::with([
            'editorialBoardMembers' => function ($query) use ($journal) {
                $query->where('journal_id', $journal->id)
                    ->where('status', '1')   // important: compare as string
                    ->orderBy('priority');
            }
        ])
            ->whereHas('editorialBoardMembers', function ($query) use ($journal) {
                $query->where('journal_id', $journal->id)
                    ->where('status', '1');      // again string
            })
            ->orderBy('priority')
            ->get();


        return view('journals.info', compact('journal', 'pages', 'editorTypes'));
    }
}
