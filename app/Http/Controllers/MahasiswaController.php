<?php

namespace App\Http\Controllers;

use App\Models\User; // Karena di gambar kau tulisannyo Data User
use App\Models\Course; 
use Illuminate\Http\Request;

class MahasiswaController extends Controller
{
    public function index()
    {
        // Ambil data user/mahasiswa
        $users = User::all();
        
        // Ambil data matkul biar sidebar dak ilang
        $allCourses = Course::all();

        return view('mahasiswa.index', compact('users', 'allCourses'));
    }
}