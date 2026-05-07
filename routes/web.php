<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\CourseController;
use Illuminate\Support\Facades\Route;
use App\Models\User;

/*
|--------------------------------------------------------------------------
| Web Routes - Sistem Manajemen Tugas (M-Tugas)
|--------------------------------------------------------------------------
*/

// Halaman Utama
Route::get('/', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

// Semua fitur wajib Login
Route::middleware(['auth'])->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    // route lain...
    
    // --- 1. DASHBOARD & ROLE MANAGEMENT ---
    Route::post('/update-role', [DashboardController::class, 'updateRole'])->name('update.role');
    
    // MENU MAHASISWA (Yang kau tanyoke tadi)
    Route::get('/mahasiswa/anggota', [DashboardController::class, 'mahasiswaIndex'])->name('mahasiswa.index');

    // --- 2. FITUR MATA KULIAH (COURSES) ---
    Route::get('/courses/create', function () {
        return view('courses.create'); 
    })->name('courses.create');

    // --- 3. FITUR TUGAS (TASKS) ---
    Route::get('/tugas-dikumpul', [DashboardController::class, 'tugasDikumpul'])->name('tugas.dikumpul');
    Route::post('/tugas/nilai/{id}', [TaskController::class, 'updateNilai'])->name('tugas.nilai');
    Route::get('/cetak-nilai', [TaskController::class, 'printNilai'])->name('tugas.print');

    Route::post('/tugas/store', [TaskController::class, 'store'])->name('tugas.store');
    Route::put('/tugas/update/{id}', [TaskController::class, 'update'])->name('tugas.update');
    Route::delete('/tugas/delete/{id}', [TaskController::class, 'destroy'])->name('tugas.destroy');

    // --- 4. MENU AKADEMIK ---
    Route::get('/tugas-kelas', function () {
        return view('tugas-kelas'); 
    })->name('tugas.index');

    Route::get('/orang', function () {
        $users = User::all(); 
        $totalSiswa = $users->count();
        // Supayo sidebar di halaman "Orang" dak kosong jugo, kito kirim allCourses
        $allCourses = \App\Models\Course::all(); 
        return view('orang', compact('users', 'totalSiswa', 'allCourses'));
    })->name('orang.index');
    
    // --- 5. PROFILE USER ---
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::get('/tes-dosen', function() {
    return "Halo Dosen!";
})->middleware(['auth', 'role:dosen']);

require __DIR__.'/auth.php';