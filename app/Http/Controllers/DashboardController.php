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
        // 1. PROTEKSI LOGIN
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $user = Auth::user();
        $inputCourseId = $request->input('course_id');

        // 2. LOGIKA DOSEN: Otomatis arahke ke matkul dio dewek kalau course_id kosong
        if ($user->role == 'dosen' && !$inputCourseId) {
            if ($user->course_id) {
                return redirect()->route('dashboard', ['course_id' => $user->course_id]);
            }
        }

        // 3. PENENTUAN COURSE ID & SIDEBAR
        if ($user->role == 'dosen') {
            $courseId = $user->course_id; 
            // Proteksi: Dosen dak boleh ngintip matkul lain lewat URL
            if ($inputCourseId && $inputCourseId != $user->course_id) {
                abort(403, 'Anda tidak memiliki akses ke mata kuliah ini.');
            }
            $allCourses = Course::where('id', $user->course_id)->get();
        } else {
            // Mahasiswa pacak liat galo matkul di sidebar
            $courseId = $inputCourseId;
            $allCourses = Course::all(); 
        }

        // 4. QUERY RIWAYAT TUGAS
        // 'with' digunoke biar dak lambat pas manggil namo user & matkul (Eager Loading)
        $query = Task::with(['user', 'course']);

        // Filter: Kalau mahasiswa, cuma tampilke tugas punyo dio dewek
        if ($user->role == 'mahasiswa') {
            $query->where('user_id', $user->id);
        }

        // Filter: Tampilke tugas berdasarkan mata kuliah yang diklik (course_id di URL)
        if ($courseId) {
            $query->where('course_id', $courseId);
        }

        // Logika Search (Bisa cari berdasar nama tugas atau NIM)
        $search = $request->input('search');
        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('task_name', 'like', "%{$search}%")
                  ->orWhere('nim', 'like', "%{$search}%");
            });
        }

        // 5. EKSEKUSI DATA KE VIEW
        $tasks = $query->latest()->paginate(10);
        $jumlahMahasiswa = User::where('role', 'mahasiswa')->count();
        $selectedCourse = $courseId ? Course::find($courseId) : null;

        return view('dashboard', compact('tasks', 'jumlahMahasiswa', 'allCourses', 'selectedCourse'));
    }

    public function mahasiswaIndex()
    {
        $user = Auth::user();
        $allCourses = ($user->role == 'dosen') 
            ? Course::where('id', $user->course_id)->get() 
            : Course::all();

        $users = User::where('role', 'mahasiswa')->get();
        $jumlahMahasiswa = $users->count();

        return view('mahasiswa.index', compact('users', 'jumlahMahasiswa', 'allCourses'));
    }

    public function tugasDikumpul(Request $request)
    {
        $user = Auth::user();
        if ($user->role !== 'dosen') {
            abort(403, 'Akses ditolak.');
        }

        $search = $request->input('search');
        $courseId = $user->course_id; 
        $allCourses = Course::where('id', $user->course_id)->get(); 

        $query = Task::with(['user', 'course'])->where('course_id', $courseId);

        if ($search) {
            $query->where(function($q) use ($search) {
                $q->whereHas('user', function($subQ) use ($search) {
                    $subQ->where('name', 'like', "%{$search}%");
                })
                ->orWhere('task_name', 'like', "%{$search}%")
                ->orWhere('nim', 'like', "%{$search}%");
            });
        }

        $tasks = $query->latest()->paginate(10);
        return view('tugas_dikumpul', compact('tasks', 'allCourses'));
    }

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