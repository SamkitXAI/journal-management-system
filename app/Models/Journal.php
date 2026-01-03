<?php


namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Journal extends Model
{
    protected $fillable = [
        'discipline_id',
        'name',
        'slug',
        'description',
        'short_description',
        'editor_in_chief',
        'cover_image',
        'issn',
        'e_issn',
        'is_active',
        'access_type',
        'is_paid',
        'status',
        'priority'
    ];

    public function discipline()
    {
        return $this->belongsTo(Discipline::class);
    }

    public function pages()
    {
        return $this->hasMany(JournalPage::class);
    }

    public function issues()
    {
        return $this->hasMany(Issue::class);
    }

    public function articles()
    {
        return $this->hasMany(Article::class);
    }
}

