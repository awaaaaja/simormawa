<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lpjs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('program_kerja_id')->constrained('program_kerjas')->cascadeOnDelete();
            $table->foreignId('proposal_id')->nullable()->constrained('proposals')->nullOnDelete();
            $table->foreignId('rab_id')->nullable()->constrained('rabs')->nullOnDelete();
            $table->foreignId('ormawa_id')->constrained('ormawas')->cascadeOnDelete();
            $table->string('nomor_lpj')->unique();
            $table->string('judul');
            $table->text('ringkasan_kegiatan')->nullable();
            $table->integer('jumlah_peserta')->nullable();
            $table->decimal('realisasi_anggaran', 15, 2)->nullable();
            $table->text('kendala')->nullable();
            $table->text('evaluasi')->nullable();
            $table->string('file_lpj')->nullable();
            $table->string('file_bukti_pengeluaran')->nullable();
            $table->enum('status', ['Belum Upload', 'Draft', 'Diajukan', 'Dalam Review', 'Revisi', 'Diterima', 'Ditolak'])->default('Belum Upload');
            $table->text('catatan_reviewer')->nullable();
            $table->timestamp('submitted_at')->nullable();
            $table->timestamp('reviewed_at')->nullable();
            $table->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lpjs');
    }
};
