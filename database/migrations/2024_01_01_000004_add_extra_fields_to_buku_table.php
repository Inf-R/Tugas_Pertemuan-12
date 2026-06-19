<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Menambahkan kolom yang dibutuhkan untuk Tugas Pertemuan 12:
     * kode_buku (untuk custom validation rule), bahasa (conditional validation),
     * isbn dan deskripsi (untuk kelengkapan data & export CSV).
     */
    public function up(): void
    {
        Schema::table('buku', function (Blueprint $table) {
            $table->string('kode_buku', 20)->nullable()->unique()->after('id');
            $table->string('bahasa', 50)->default('Indonesia')->after('tahun_terbit');
            $table->string('isbn', 20)->nullable()->after('penerbit');
            $table->text('deskripsi')->nullable()->after('harga');
        });
    }

    public function down(): void
    {
        Schema::table('buku', function (Blueprint $table) {
            $table->dropColumn(['kode_buku', 'bahasa', 'isbn', 'deskripsi']);
        });
    }
};
