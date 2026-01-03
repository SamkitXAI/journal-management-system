<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ArticleMedia extends Model
{
    protected $fillable = [
        'article_id', 'section_id', 'type', 'figure_label',
        'caption', 'file_path', 'embed_order', 'status', 'priority'
    ];

    public function article()
    {
        return $this->belongsTo(Article::class);
    }

    public function section()
    {
        return $this->belongsTo(ArticleSection::class);
    }
}

