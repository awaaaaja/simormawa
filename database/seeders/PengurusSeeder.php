<?php

namespace Database\Seeders;

use App\Models\Ormawa;
use App\Models\Pengurus;
use Illuminate\Database\Seeder;

class PengurusSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            'BEM Universitas Adzkia' => [
                ['Rafi Maulana', '24010001', 'Ketua'],
                ['Intan Sari', '24010002', 'Wakil Ketua'],
                ['Maya Putri', '24010003', 'Sekretaris'],
                ['Rizky Akbar', '24010004', 'Bendahara'],
            ],
            'MPM Universitas Adzkia' => [
                ['Nadia Putri', '24020001', 'Ketua'],
                ['Farhan Zikri', '24020002', 'Wakil Ketua'],
                ['Siti Aisyah', '24020003', 'Sekretaris'],
                ['Ilham Saputra', '24020004', 'Bendahara'],
            ],
            'HIMA Informatika' => [
                ['Fauzan Hakim', '24030001', 'Ketua'],
                ['Rahma Nabila', '24030002', 'Wakil Ketua'],
                ['Alif Pranata', '24030003', 'Sekretaris'],
                ['Zahra Fitri', '24030004', 'Bendahara'],
            ],
        ];

        foreach ($data as $ormawaName => $pengurus) {
            $ormawa = Ormawa::where('nama', $ormawaName)->firstOrFail();

            foreach ($pengurus as [$nama, $nim, $jabatan]) {
                Pengurus::create([
                    'ormawa_id' => $ormawa->id,
                    'nama' => $nama,
                    'nim' => $nim,
                    'prodi' => $ormawa->program_studi ?? 'Lintas Program Studi',
                    'fakultas' => $ormawa->fakultas,
                    'jabatan' => $jabatan,
                    'divisi' => in_array($jabatan, ['Ketua', 'Wakil Ketua'], true) ? 'Pimpinan' : 'BPH',
                    'kontak' => '0812' . random_int(10000000, 99999999),
                    'periode' => '2025/2026',
                    'status' => true,
                ]);
            }
        }
    }
}
