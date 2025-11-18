<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Movie extends Model
{
    use SoftDeletes;

    protected $fillable =['tittle', 'genre', 'duration', 'description', 'age_rating', 'director', 'poster', 'actived'];

    public function schedules()
    {
        return $this->hasMany(schedule::class);
    }
}