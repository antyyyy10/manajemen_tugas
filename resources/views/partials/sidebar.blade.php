<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\User;
use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();

        // --- 1. OTOMATIS MASUK KE MK DOSEN (REDIRECT) ---
        if ($user->role == 'dosen' && !$request->has('course_id')) {
            return redirect()->route('dashboard', ['course_id' => $user->course_id]);
        }

        $search = $request->input('search');
        $inputCourseId = $request->input('course_id');

        // --- 2. SECURITY & DATA FILTER ---
        if ($user->role == 'dosen') {
            $courseId = $user->course_id; 
            
            // Proteksi: Dosen dilarang ganti ID matkul manual di URL
            if ($inputCourseId && $inputCourseId != $user->course_id) {
                abort(403, 'Anda tidak memiliki akses ke mata kuliah ini.');
            }
            // Sidebar dosen cuma nampilke 1 Matkul nyo dewek
            $allCourses = Course::where('id', $user->course_id)->get();
        } else {
            // Mahasiswa & Admin bebas milih matkul
            $courseId = $inputCourseId;
            $allCourses = Course::all(); 
        }

        $jumlahMahasiswa = User::where('role', 'mahasiswa')->count();
        $selectedCourse = $courseId ? Course::find($courseId) : null;
        $query = Task::with(['user', 'course']);

        // Filter Tugas punyo mahasiswa itu dewek
        if ($user->role == 'mahasiswa') {
            $query->where('user_id', $user->id);
        }

        // Jalanke Filter Matkul
        if ($courseId) {
            $query->where('course_id', $courseId);
        }

        // Pencarian
        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('task_name', 'like', "%{$search}%")
                  ->orWhere('nim', 'like', "%{$search}%");
            });
        }

        $tasks = $query->latest()->paginate(10);

        return view('dashboard', compact('tasks', 'jumlahMahasiswa', 'allCourses', 'selectedCourse'));
    }

    // Fungsi update role dan lainnya tetep samo
    public function updateRole(Request $request)
    {
        $user = User::find(Auth::id());
        $roleTujuan = ($user->role == 'dosen') ? 'mahasiswa' : 'dosen';
        if ($roleTujuan == 'dosen') {
            $request->validate(['password' => 'required']);
            if (!Hash::check($request->password, $user->password)) {
                return back()->with('error', 'Password salah!');
            }
        }
        $user->role = $roleTujuan;
        $user->save();
        return back()->with('success', 'Role berhasil diubah.');
    }
}