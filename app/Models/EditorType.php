<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class EditorType extends Model
{
    use HasFactory;

    protected $table = 'editor_type';

    protected $fillable = [
        'name',
        'status',
        'priority',
    ];

    public function editorialBoardMembers()
    {
        return $this->hasMany(JournalEditorialBoard::class, 'type_id');
    }
}
