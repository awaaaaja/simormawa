<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kalender_kegiatans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ormawa_id')->nullable()->constrained('ormawas')->nullOnDelete();
            $table->foreignId('program_kerja_id')->nullable()->constrained('program_kerjas')->nullOnDelete();
            $table->string('nama_kegiatan');
            $table->date('tanggal_mulai');
            $table->date('tanggal_selesai')->nullable();
            $table->time('jam_mulai')->nullable();
            $table->time('jam_selesai')->nullable();
            $table->string('lokasi')->nullable();
            $table->text('deskripsi')->nullable();
            $table->enum('status', ['Direncanakan', 'Disetujui', 'Berjalan', 'Selesai', 'Dibatalkan'])->default('Direncanakan');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kalender_kegiatans');
    }
};
