<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ormawas', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('slug')->unique();
            $table->enum('jenis_ormawa', ['BEM', 'MPM', 'HIMA/HMPS', 'UKM', 'Komunitas', 'Lembaga Semi Otonom']);
            $table->string('fakultas')->nullable();
            $table->string('program_studi')->nullable();
            $table->string('logo')->nullable();
            $table->text('deskripsi')->nullable();
            $table->text('visi')->nullable();
            $table->text('misi')->nullable();
            $table->string('ketua')->nullable();
            $table->string('kontak')->nullable();
            $table->string('email')->nullable();
            $table->string('instagram')->nullable();
            $table->string('periode')->nullable();
            $table->string('sk_kepengurusan')->nullable();
            $table->boolean('status')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ormawas');
    }
};
