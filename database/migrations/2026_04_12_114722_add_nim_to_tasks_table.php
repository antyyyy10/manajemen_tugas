<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tasks', function (Blueprint $table) {
            // Kita bungkus pakai IF untuk ngecek apakah kolom sudah ada atau belum
            if (!Schema::hasColumn('tasks', 'nim')) {
                $table->string('nim')->after('task_name')->nullable();
            }
            
            // Kolom 'nama_mahasiswa' dan 'keterangan' kita hapus dari sini 
            // karena error tadi bilang mereka sudah ada di database.
        });
    }

    public function down(): void
    {
        Schema::table('tasks', function (Blueprint $table) {
            if (Schema::hasColumn('tasks', 'nim')) {
                $table->dropColumn('nim');
            }
        });
    }
};