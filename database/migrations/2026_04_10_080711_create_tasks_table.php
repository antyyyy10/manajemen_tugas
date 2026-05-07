<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('tasks', function (Blueprint $table) {
            $table->id();
            
            // 1. Menghubungkan ke tabel users (ID unik akun)
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            
            // 2. Tambahkan kolom Nama dan NIM agar sesuai dengan modal di gambar
            $table->string('nama_mahasiswa'); 
            $table->string('nim');
            
            // 3. Menyimpan lokasi/path file tugas
            $table->string('file_path');
            
            // 4. Menyimpan catatan tambahan
            $table->text('keterangan')->nullable();

            // 5. Tambahkan kolom nilai (karena di dashboard ada kolom nilai)
            $table->integer('nilai')->default(0); 
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tasks');
    }
};