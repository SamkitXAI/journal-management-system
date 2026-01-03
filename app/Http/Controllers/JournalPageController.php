<?php

namespace App\Http\Controllers;

use App\Models\Journal;
use App\Models\Article;
use Illuminate\Support\Facades\Blade;
use Illuminate\Http\Request;
use App\Models\EditorType;
use App\Models\JournalEditorialBoard;

class JournalPageController extends Controller
{
    public function show($journalSlug, $pageSlug)
    {
        $journal = Journal::where('slug', $journalSlug)->firstOrFail();

        switch ($pageSlug) {
            case 'ahead-of-print':
                $articles = $journal->articles()
                    ->whereNull('issue_id')
                    ->where('status', 'published')
                    ->orderByDesc('published_at')
                    ->get();

                return view('journals.pages.ahead_of_print', compact('journal', 'articles'));

            case 'indexing-and-abstraction':
                $page = $journal->pages()->where('slug', $pageSlug)->first();
                return view('journals.pages.indexing_and_abstractions', compact('journal', 'page'));

            case 'about-the-journal':
                $page = $journal->pages()->where('slug', $pageSlug)->first();
                return view('journals.pages.about_the_journal', compact('journal', 'page'));

            case 'editorial-board':
                $page = $journal->pages()->where('slug', $pageSlug)->first();

                $editorTypes = EditorType::with(['editorialBoardMembers' => function ($query) use ($journal) {
                    $query->where('journal_id', $journal->id)
                        ->orderBy('priority'); // Member-level priority
                }])
                    ->whereHas('editorialBoardMembers', function ($query) use ($journal) {
                        $query->where('journal_id', $journal->id);
                    })
                    ->orderBy('priority') // EditorType-level priority
                    ->get();

                return view('journals.pages.editorial_board', compact('journal', 'page', 'editorTypes'));

            case 'author-guidelines':
                $page = $journal->pages()->where('slug', $pageSlug)->first();
                return view('journals.pages.author_guidelines', compact('journal', 'page'));

            case 'info-for-authors':
                $page = $journal->pages()->where('slug', $pageSlug)->first();
                $page->content = html_entity_decode(html_entity_decode($page->content));
                $page->content = str_replace('', '', $page->content); // remove bullet chars
                $page->content = Blade::render($page->content);

                return view('journals.pages.info-for-authors', compact('journal', 'page'));

                // Add more static slugs with custom views as needed
        }

        // Fallback: dynamic content from `pages` table
        $page = $journal->pages()->where('slug', $pageSlug)->first();

        if ($page) {
            return view('journals.pages.show', compact('journal', 'page'));
        }

        // Fallback: show a default error/static page
        return view('journals.pages.default', compact('journal', 'pageSlug'));
    }
}
