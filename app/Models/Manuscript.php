<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Manuscript extends Model
{

    protected $fillable = [
        'journal_id',
        'user_id',
        'section_type_id',
        'title',
        'slug',
        'file_path',
        'abstract',
        'status',
        'status_label',
    ];

    use SoftDeletes;

    public function journal()
    {
        return $this->belongsTo(Journal::class);
    }

    public function author()
    {
        return $this->belongsTo(JournalUser::class, foreignKey: 'user_id');
    }

    public function sectionType()
    {
        return $this->belongsTo(SectionType::class);
    }
}
