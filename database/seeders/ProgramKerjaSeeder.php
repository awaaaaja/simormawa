<?php

namespace Database\Seeders;

use App\Models\Ormawa;
use App\Models\ProgramKerja;
use Illuminate\Database\Seeder;

class ProgramKerjaSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            ['ormawa' => 'BEM Universitas Adzkia', 'nama_program' => 'Orientasi Mahasiswa Baru 2026', 'estimasi_anggaran' => 12500000, 'status' => 'Berjalan'],
            ['ormawa' => 'BEM Universitas Adzkia', 'nama_program' => 'Seminar Nasional Kepemimpinan', 'estimasi_anggaran' => 7500000, 'status' => 'Disetujui'],
            ['ormawa' => 'HIMA Informatika', 'nama_program' => 'Workshop Pemrograman Web', 'estimasi_anggaran' => 3500000, 'status' => 'Disetujui'],
            ['ormawa' => 'HIMA Informatika', 'nama_program' => 'Kompetisi Coding Antar Kampus', 'estimasi_anggaran' => 4500000, 'status' => 'Selesai'],
            ['ormawa' => 'UKM Seni', 'nama_program' => 'Festival Seni Mahasiswa', 'estimasi_anggaran' => 5000000, 'status' => 'Berjalan'],
            ['ormawa' => 'UKM Seni', 'nama_program' => 'Pelatihan Vokal dan Musik', 'estimasi_anggaran' => 2750000, 'status' => 'Selesai'],
        ];

        foreach ($items as $index => $item) {
            $ormawa = Ormawa::where('nama', $item['ormawa'])->firstOrFail();

            ProgramKerja::create([
                'ormawa_id' => $ormawa->id,
                'nama_program' => $item['nama_program'],
                'deskripsi' => 'Program kerja demo untuk alur administrasi kegiatan SIM ORMAWA.',
                'tujuan' => 'Meningkatkan kapasitas, partisipasi, dan kolaborasi mahasiswa.',
                'penanggung_jawab' => $ormawa->ketua,
                'tanggal_mulai' => now()->addDays(10 + ($index * 5))->toDateString(),
                'tanggal_selesai' => now()->addDays(11 + ($index * 5))->toDateString(),
                'lokasi' => 'Kampus Universitas Adzkia',
                'target_peserta' => 80 + ($index * 15),
                'estimasi_anggaran' => $item['estimasi_anggaran'],
                'status' => $item['status'],
                'periode' => '2025/2026',
            ]);
        }
    }
}
