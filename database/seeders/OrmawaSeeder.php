<?php

namespace Database\Seeders;

use App\Models\Ormawa;
use Illuminate\Database\Seeder;

class OrmawaSeeder extends Seeder
{
    public function run(): void
    {
        $ormawas = [
            ['nama' => 'BEM Universitas Adzkia', 'jenis_ormawa' => 'BEM', 'ketua' => 'Rafi Maulana'],
            ['nama' => 'MPM Universitas Adzkia', 'jenis_ormawa' => 'MPM', 'ketua' => 'Nadia Putri'],
            ['nama' => 'HIMA Informatika', 'jenis_ormawa' => 'HIMA/HMPS', 'program_studi' => 'Informatika', 'ketua' => 'Fauzan Hakim'],
            ['nama' => 'UKM Seni', 'jenis_ormawa' => 'UKM', 'ketua' => 'Salsa Amalia'],
        ];

        foreach ($ormawas as $ormawa) {
            Ormawa::updateOrCreate(
                ['nama' => $ormawa['nama']],
                [
                    ...$ormawa,
                    'deskripsi' => 'Organisasi mahasiswa aktif di lingkungan KM Universitas Adzkia.',
                    'visi' => 'Menjadi organisasi mahasiswa yang aktif, kolaboratif, dan berdampak.',
                    'misi' => 'Menguatkan tata kelola organisasi, kaderisasi, dan kegiatan mahasiswa.',
                    'periode' => '2025/2026',
                    'status' => true,
                ],
            );
        }
    }
}
