<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class JournalEditorialBoard extends Model
{
    use HasFactory;

    protected $table = 'journal_editorial_board';

    protected $fillable = [
        'journal_id',
        'name',
        'type_id',
        'designation',
        'email',
        'affiliation_name',
        'status',
        'priority',
    ];

    public function editorType()
    {
        return $this->belongsTo(EditorType::class, 'type_id');
    }

    public function journal()
    {
        return $this->belongsTo(Journal::class, 'journal_id');
    }
}
