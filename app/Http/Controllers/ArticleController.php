<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Journal;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage; // This can be removed if not used elsewhere

class ArticleController extends Controller
{
    /**
     * Display a specific article.
     *
     * @param  string  $journalSlug
     * @param  string  $articleSlug
     * @return \Illuminate\View\View
     */
    public function show($journalSlug, $articleSlug)
    {
        $article = Article::with(['journal', 'issue'])->where('slug', $articleSlug)->firstOrFail();

        // Ensure the article belongs to the journal specified in the URL
        if ($article->journal->slug !== $journalSlug) {
            abort(404);
        }

        $journal = $article->journal;

        return view('articles.show', compact('article', 'journal'));
    }

    /**
     * Handle the request to download an article's PDF file from the public directory.
     *
     * @param  string  $journalSlug
     * @param  string  $articleSlug
     * @return \Symfony\Component\HttpFoundation\BinaryFileResponse
     */
    public function downloadPdf($journalSlug, $articleSlug)
    {
        $article = Article::with('journal')->where('slug', $articleSlug)->firstOrFail();

        // Ensure the article belongs to the journal specified in the URL
        if ($article->journal->slug !== $journalSlug) {
            abort(404);
        }

        // 1. Check if the article model has a path for the PDF
        if (empty($article->pdf_path)) {
            abort(404, 'PDF not found for this article.');
        }

        // 2. Create the full path to the file within the public directory
        $filePath = public_path($article->pdf_path);

        // 3. Check if the file actually exists at that path
        if (!file_exists($filePath)) {
            abort(404, 'File does not exist.');
        }

        // 4. Return the file as a download response directly from the public path
        return response()->download($filePath);
    }
}
