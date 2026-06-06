<?php

namespace Database\Seeders;

use App\Models\Aspirasi;
use Illuminate\Database\Seeder;

class AspirasiSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            ['nama' => 'Rina Amelia', 'nim' => '23101001', 'prodi' => 'Informatika', 'kategori' => 'Saran', 'judul' => 'Perlu kalender kegiatan terpadu', 'isi' => 'Mahasiswa membutuhkan kalender kegiatan ORMAWA yang lebih mudah dipantau agar jadwal tidak bentrok.', 'status' => 'Masuk', 'is_anonim' => false],
            ['nama' => null, 'nim' => null, 'prodi' => null, 'kategori' => 'Kritik', 'judul' => 'Informasi kegiatan sering mendadak', 'isi' => 'Publikasi kegiatan sebaiknya dilakukan lebih awal agar mahasiswa dapat menyiapkan waktu dengan baik.', 'status' => 'Diproses', 'is_anonim' => true],
            ['nama' => 'Doni Saputra', 'nim' => '23102002', 'prodi' => 'PGSD', 'kategori' => 'Pengaduan', 'judul' => 'Ruang sekretariat perlu jadwal pakai', 'isi' => 'Beberapa organisasi menggunakan ruang sekretariat bersamaan sehingga perlu jadwal pemakaian yang lebih rapi.', 'status' => 'Selesai', 'is_anonim' => false, 'tanggapan' => 'Jadwal penggunaan sekretariat akan dibuat melalui SIM ORMAWA.'],
            ['nama' => null, 'nim' => null, 'prodi' => null, 'kategori' => 'Laporan Fasilitas', 'judul' => 'Papan informasi perlu diperbarui', 'isi' => 'Papan informasi kegiatan mahasiswa perlu diperbarui secara berkala dan sinkron dengan portal digital.', 'status' => 'Masuk', 'is_anonim' => true],
            ['nama' => 'Putri Lestari', 'nim' => '23103003', 'prodi' => 'Kewirausahaan', 'kategori' => 'Rekomendasi', 'judul' => 'Kolaborasi bazar antar ORMAWA', 'isi' => 'ORMAWA dapat membuat agenda bazar kolaboratif untuk mendukung kreativitas dan usaha mahasiswa.', 'status' => 'Diproses', 'is_anonim' => false],
        ];

        foreach ($items as $item) {
            Aspirasi::create($item);
        }
    }
}
