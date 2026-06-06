<?php

namespace Database\Seeders;

use App\Models\Berita;
use App\Models\User;
use Illuminate\Database\Seeder;

class BeritaSeeder extends Seeder
{
    public function run(): void
    {
        $penulis = User::where('email', 'bem@simormawa.test')->first();

        $items = [
            ['judul' => 'MPM Gelar Forum Aspirasi Mahasiswa Bulanan', 'kategori' => 'Kegiatan ORMAWA'],
            ['judul' => 'HIMA Informatika Adakan Workshop UI/UX', 'kategori' => 'Kegiatan ORMAWA'],
            ['judul' => 'UKM Seni Tampilkan Pentas Kolaborasi', 'kategori' => 'Kegiatan ORMAWA'],
            ['judul' => 'BEM Adzkia Raih Penghargaan ORMAWA Terbaik', 'kategori' => 'Prestasi Mahasiswa'],
        ];

        foreach ($items as $index => $item) {
            Berita::create([
                'judul' => $item['judul'],
                'isi' => '<p>' . $item['judul'] . ' menjadi bagian dari publikasi kegiatan mahasiswa Universitas Adzkia. Kegiatan ini mendorong kolaborasi, kreativitas, dan partisipasi aktif mahasiswa.</p>',
                'kategori' => $item['kategori'],
                'penulis_id' => $penulis?->id,
                'status' => 'Publikasi',
                'published_at' => now()->subDays($index + 1),
            ]);
        }
    }
}
