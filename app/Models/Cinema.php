<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Cinema extends Model
{
    //mengaktifkan soft delete
    use SoftDeletes;

    //mendaftarkan kolom kolom selain yg bawaanya, selain id dan timestamps softdeletes. agar dapat diisi datang ke column tsb
    protected $fillable = ['name', 'location'];

        public function schedules(){
        return $this->hasMany(Schedule::class);
    }
}