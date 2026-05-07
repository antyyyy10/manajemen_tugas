<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Jalankan migration untuk nambah kolom course_id.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // 1. Buat kolom course_id diletakkan setelah kolom role
            $table->unsignedBigInteger('course_id')->nullable()->after('role');

            // 2. Tambahke hubungan (Foreign Key) ke tabel courses
            // Artinyo: course_id di tabel users harus ado di kolom id tabel courses
            $table->foreign('course_id')
                  ->references('id')
                  ->on('courses')
                  ->onDelete('set null'); // Kalo matkul dihapus, akun dosen dak melok terhapus
        });
    }

    /**
     * Batalkan migration (Rollback).
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Hapus hubungan foreign key dulu baru hapus kolomnyo
            $table->dropForeign(['course_id']);
            $table->dropColumn('course_id');
        });
    }
};