<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rabs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('program_kerja_id')->constrained('program_kerjas')->cascadeOnDelete();
            $table->foreignId('proposal_id')->nullable()->constrained('proposals')->cascadeOnDelete();
            $table->foreignId('ormawa_id')->constrained('ormawas')->cascadeOnDelete();
            $table->string('nomor_rab')->unique();
            $table->string('judul');
            $table->decimal('total_anggaran', 15, 2)->nullable();
            $table->string('sumber_dana')->nullable();
            $table->string('file_rab')->nullable();
            $table->enum('status', ['Draft', 'Diajukan', 'Dalam Review', 'Revisi', 'Disetujui', 'Ditolak'])->default('Draft');
            $table->text('catatan_reviewer')->nullable();
            $table->timestamp('submitted_at')->nullable();
            $table->timestamp('reviewed_at')->nullable();
            $table->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rabs');
    }
};
