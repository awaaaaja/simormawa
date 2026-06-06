<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('beritas', function (Blueprint $table) {
            $table->id();
            $table->string('judul');
            $table->string('slug')->unique();
            $table->longText('isi');
            $table->string('gambar')->nullable();
            $table->enum('kategori', ['Kegiatan ORMAWA', 'Prestasi Mahasiswa', 'Pengumuman', 'Artikel Mahasiswa', 'Agenda Kampus', 'Rilis Resmi KM']);
            $table->foreignId('penulis_id')->nullable()->constrained('users')->nullOnDelete();
            $table->enum('status', ['Draft', 'Publikasi'])->default('Draft');
            $table->timestamp('published_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('beritas');
    }
};
