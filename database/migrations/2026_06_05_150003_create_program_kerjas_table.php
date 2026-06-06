<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('program_kerjas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ormawa_id')->constrained('ormawas')->cascadeOnDelete();
            $table->string('nama_program');
            $table->text('deskripsi')->nullable();
            $table->text('tujuan')->nullable();
            $table->string('penanggung_jawab')->nullable();
            $table->date('tanggal_mulai')->nullable();
            $table->date('tanggal_selesai')->nullable();
            $table->string('lokasi')->nullable();
            $table->integer('target_peserta')->nullable();
            $table->decimal('estimasi_anggaran', 15, 2)->nullable();
            $table->enum('status', ['Draft', 'Direncanakan', 'Diajukan', 'Disetujui', 'Berjalan', 'Selesai', 'Ditunda', 'Dibatalkan'])->default('Draft');
            $table->string('periode')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('program_kerjas');
    }
};
