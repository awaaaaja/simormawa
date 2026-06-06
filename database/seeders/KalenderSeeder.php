<?php

namespace Database\Seeders;

use App\Models\KalenderKegiatan;
use App\Models\Ormawa;
use App\Models\ProgramKerja;
use Illuminate\Database\Seeder;

class KalenderSeeder extends Seeder
{
    public function run(): void
    {
        $programs = ProgramKerja::with('ormawa')->take(5)->get();

        foreach ($programs as $index => $program) {
            KalenderKegiatan::create([
                'ormawa_id' => $program->ormawa_id,
                'program_kerja_id' => $program->id,
                'nama_kegiatan' => $program->nama_program,
                'tanggal_mulai' => now()->startOfMonth()->addDays(7 + ($index * 5))->toDateString(),
                'tanggal_selesai' => now()->startOfMonth()->addDays(7 + ($index * 5))->toDateString(),
                'jam_mulai' => '09:00:00',
                'jam_selesai' => '15:00:00',
                'lokasi' => 'Kampus Universitas Adzkia',
                'deskripsi' => 'Agenda demo kalender kegiatan ORMAWA.',
                'status' => $index % 2 === 0 ? 'Disetujui' : 'Direncanakan',
            ]);
        }

        KalenderKegiatan::create([
            'ormawa_id' => Ormawa::where('nama', 'Komunitas Digital Kreatif')->value('id'),
            'nama_kegiatan' => 'Kelas Konten Digital Mahasiswa',
            'tanggal_mulai' => now()->addMonth()->startOfMonth()->addDays(10)->toDateString(),
            'tanggal_selesai' => now()->addMonth()->startOfMonth()->addDays(10)->toDateString(),
            'jam_mulai' => '13:00:00',
            'jam_selesai' => '16:00:00',
            'lokasi' => 'Labor Komputer',
            'deskripsi' => 'Agenda komunitas untuk produksi konten digital kampus.',
            'status' => 'Direncanakan',
        ]);
    }
}
