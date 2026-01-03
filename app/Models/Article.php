<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Article extends Model
{
    protected $fillable = [
        'journal_id', 'user_id', 'issue_id', 'section_type_id', 'title', 'doi', 'slug', 'authors', 'abstract', 'start_page', 'end_page', 'pdf_path', 'manuscript_path',
        'thumb_path', 'status', 'access_type', 'is_paid', 'status_label', 'priority', 'published_at'
    ];

    public function journal()
    {
        return $this->belongsTo(Journal::class);
    }

    public function issue()
    {
        return $this->belongsTo(Issue::class);
    }

    public function sectionType()
    {
        return $this->belongsTo(SectionType::class);
    }

    public function sections()
    {
        return $this->hasMany(ArticleSection::class);
    }

    public function media()
    {
        return $this->hasMany(ArticleMedia::class);
    }

     public function isStandalone()
    {
        return is_null($this->issue_id);
    }
}

