<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('dokumentasis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('lpj_id')->nullable()->constrained('lpjs')->nullOnDelete();
            $table->foreignId('program_kerja_id')->nullable()->constrained('program_kerjas')->nullOnDelete();
            $table->foreignId('ormawa_id')->nullable()->constrained('ormawas')->nullOnDelete();
            $table->string('file');
            $table->string('caption')->nullable();
            $table->string('jenis_file')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dokumentasis');
    }
};
