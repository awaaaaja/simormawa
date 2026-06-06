<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('aspirasies', function (Blueprint $table) {
            $table->id();
            $table->string('nama')->nullable();
            $table->string('nim')->nullable();
            $table->string('prodi')->nullable();
            $table->enum('kategori', ['Kritik', 'Saran', 'Pengaduan', 'Rekomendasi', 'Laporan Fasilitas', 'Isu Akademik', 'Isu Organisasi', 'Isu Kemahasiswaan']);
            $table->string('judul');
            $table->text('isi');
            $table->string('lampiran')->nullable();
            $table->enum('status', ['Masuk', 'Diverifikasi', 'Diproses', 'Ditindaklanjuti', 'Selesai', 'Ditolak'])->default('Masuk');
            $table->text('tanggapan')->nullable();
            $table->boolean('is_anonim')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('aspirasies');
    }
};
