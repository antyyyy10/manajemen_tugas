<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View; // WAJIB ADA
use App\Models\Course; // WAJIB ADA

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Ini adalah 'mantra' utama supaya daftar matkul ada di semua halaman
        View::composer('partials.sidebar', function ($view) {
            $view->with('allCourses', Course::all());
        });
    }
}