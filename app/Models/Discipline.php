<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Discipline extends Model
{
    protected $fillable = ['category_id', 'name', 'slug', 'status', 'priority'];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function journals()
    {
        return $this->hasMany(Journal::class);
    }
}
