<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Issue extends Model
{
    protected $fillable = [
        'journal_id',
        'volume',
        'issue_number',
        'title',
        'slug',
        'published_at',
        'is_current',
        'access_type',
        'editor_in_chief',
        'editorial_board',
        'cover_image',
        'summary',
        'article_count',
        'is_active',
    ];

    protected $casts = [
        'editorial_board' => 'array',
        'published_at' => 'date',
        'is_current' => 'boolean',
        'is_active' => 'boolean',
    ];

    // Relationships
    public function journal()
    {
        return $this->belongsTo(Journal::class);
    }

    public function articles()
    {
        return $this->hasMany(Article::class);
    }

    public function getCitationInfoAttribute()
    {
        $volume = $this->volume ?? '';
        $issue = $this->issue_number ?? '';
        $published = $this->volume_month ?? ''; // fallback in case null
        return "Vol {$volume}({$issue}), {$published}";
    }
}
