<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Storage;
use App\Models\ArticleUpload;
use lywzx\epub\EpubParser;


class EpubRenderController extends Controller
{
    public function show($articleId)
    {
        $upload = \App\Models\ArticleUpload::where('article_id', $articleId)->firstOrFail();
        $epubPath = storage_path('app/' . $upload->epub_path);

        $parser = new EpubParser();
        $parser->load($epubPath);

        $contentHtml = '';

        foreach ($parser->getFileList() as $file) {
            if (str_ends_with($file, '.html') || str_ends_with($file, '.xhtml')) {
                $contentHtml .= $parser->getFileContent($file);
            }
        }

        return view('epub.view', compact('contentHtml'));
    }
}
