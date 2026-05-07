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
        Schema::table('tasks', function (Blueprint $table) {
            // Menambahkan kolom course_id setelah kolom user_id
            $table->unsignedBigInteger('course_id')->nullable()->after('user_id');

            // Opsional: Aktifkan ini jika tabel courses sudah ada datanya
            // $table->foreign('course_id')->references('id')->on('courses')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tasks', function (Blueprint $table) {
            // Menghapus kolom jika migration di-rollback
            $table->dropColumn('course_id');
        });
    }
};