<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    protected $fillable = ['course_name'];

    // Relasi: Satu Mata Kuliah bisa punya banyak Tugas
    public function tasks()
    {
        return $this->hasMany(Task::class);
    }
}