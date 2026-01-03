<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ArticleUpload extends Model {
    protected $fillable = ['article_id', 'epub_path'];
    public function article() {
        return $this->belongsTo(Article::class);
    }
}
