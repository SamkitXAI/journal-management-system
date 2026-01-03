<?php


namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ArticleUpload;

class ArticleUploadController extends Controller
{
    public function uploadEpub(Request $request, $articleId)
    {
        $request->validate([
            'epub' => 'required|file|mimes:epub'
        ]);

        $path = $request->file('epub')->store('epubs');

        ArticleUpload::create([
            'article_id' => $articleId,
            'epub_path' => $path,
        ]);

        return back()->with('success', 'EPUB uploaded successfully.');
    }
}

