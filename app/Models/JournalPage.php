<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JournalPage extends Model
{
    protected $fillable = ['journal_id', 'slug', 'type', 'content', 'sort_order', 'status', 'priority'];

    public function journal()
    {
        return $this->belongsTo(Journal::class);
    }
}

