<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ArticleSection extends Model
{
    protected $fillable = ['article_id', 'heading', 'content', 'sort_order', 'status', 'priority'];

    public function article()
    {
        return $this->belongsTo(Article::class);
    }

    public function media()
    {
        return $this->hasMany(ArticleMedia::class, 'section_id');
    }
}
