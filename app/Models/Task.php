<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    use HasFactory;

    // WAJIB ADO INI! Kalau course_id dak kado di sini, dio dak bakal tersimpan
    protected $fillable = [
        'user_id',
        'course_id',
        'task_name',
        'nama_mahasiswa',
        'nim',
        'file_path',
        'keterangan',
        'nilai'
    ];

    public function course() {
        return $this->belongsTo(Course::class);
    }

    public function user() {
        return $this->belongsTo(User::class);
    }
}