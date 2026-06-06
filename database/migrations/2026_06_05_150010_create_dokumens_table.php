<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('dokumens', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ormawa_id')->nullable()->constrained('ormawas')->nullOnDelete();
            $table->string('judul');
            $table->string('kategori')->nullable();
            $table->string('file')->nullable();
            $table->enum('akses', ['Public', 'Internal ORMAWA', 'BEM', 'MPM', 'Kemahasiswaan', 'Super Admin'])->default('Public');
            $table->text('deskripsi')->nullable();
            $table->foreignId('uploaded_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dokumens');
    }
};
