<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $fillable = ['name', 'slug', 'status', 'priority'];

    public function disciplines()
    {
        return $this->hasMany(Discipline::class);
    }
}

