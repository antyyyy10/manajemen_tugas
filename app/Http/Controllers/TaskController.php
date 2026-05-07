<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\User;
use App\Models\Course; 
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;

class TaskController extends Controller
{
    /**
     * Tampilan Dashboard dengan Fitur Search & Auto-Filter Dosen
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        $search = $request->query('search');
        $courseId = $request->query('course_id'); 

        // 1. LOGIKA OTOMATIS DOSEN:
        // Jika login sebagai dosen dan belum pilih mata kuliah, otomatis cari kelasnya
        if ($user->role === 'dosen' && !$courseId) {
            // Mencari matkul yang diampu oleh user ini (pastikan di HeidiSQL tabel courses kolom user_id sudah diisi ID Dosen)
            $myCourse = Course::where('user_id', $user->id)->first();
            if ($myCourse) {
                $courseId = $myCourse->id;
            }
        }

        $jumlahMahasiswa = User::where('role', 'mahasiswa')->count();
        $query = Task::with(['course', 'user']); 

        // 2. FILTER ROLE:
        // Dosen bisa melihat semua tugas, Mahasiswa hanya melihat miliknya sendiri
        if ($user->role !== 'dosen') {
            $query->where('user_id', $user->id);
        }

        // 3. FILTER MATA KULIAH:
        if ($courseId) {
            $query->where('course_id', $courseId);
        }

        // 4. FITUR PENCARIAN:
        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('task_name', 'like', "%{$search}%")
                  ->orWhere('nim', 'like', "%{$search}%")
                  ->orWhere('nama_mahasiswa', 'like', "%{$search}%");
            });
        }

        $tasks = $query->latest()->get();
        $selectedCourse = $courseId ? Course::find($courseId) : null;

        return view('dashboard', compact('tasks', 'jumlahMahasiswa', 'selectedCourse'));
    }

    /**
     * Simpan tugas baru (Mahasiswa)
     */
    public function store(Request $request)
    {
        $request->validate([
            'course_id'  => 'required', 
            'task_name'  => 'required|string', 
            'file_tugas' => 'required|mimes:pdf,zip,rar|max:5120',
            'nim'        => 'required|string'
        ]);

        $path = $request->file('file_tugas')->store('tugas', 'public');

        // LOGIKA PENYELAMAT NAMA:
        // Jika yang login dosen (ngetes), set nama jadi 'Acia'. Jika mhs, ambil nama asli profil.
        $namaPengirim = (Auth::user()->role === 'dosen') ? "Acia" : Auth::user()->name;

        Task::create([
            'user_id'         => Auth::id(), 
            'course_id'       => $request->course_id, 
            'task_name'       => $request->task_name, 
            'nama_mahasiswa'  => $namaPengirim, 
            'nim'             => $request->nim,
            'file_path'       => $path,
            'keterangan'      => $request->keterangan ?? '-',
            'nilai'           => 0 
        ]);

        return redirect()->route('dashboard', ['course_id' => $request->course_id])
                         ->with('success', 'Tugas berhasil diupload!');
    }

    public function updateNilai(Request $request, $id)
    {
        $request->validate(['nilai' => 'required|integer|min:0|max:100']);
        $task = Task::findOrFail($id);
        $task->update(['nilai' => $request->nilai]);
        return back()->with('success', 'Nilai berhasil disimpan!');
    }

    public function printNilai()
    {
        $tasks = Task::with(['course', 'user'])->latest()->get();
        return view('tasks.print', compact('tasks'));
    }

    public function destroy($id)
    {
        $task = Task::where('id', $id)->where('user_id', Auth::id())->firstOrFail();
        if ($task->file_path) { 
            Storage::disk('public')->delete($task->file_path); 
        }
        $task->delete();
        return back()->with('success', 'Tugas berhasil dihapus!');
    }
}