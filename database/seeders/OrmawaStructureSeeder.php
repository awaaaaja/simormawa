<?php

namespace Database\Seeders;

use App\Models\Ormawa;
use App\Models\OrmawaDivision;
use App\Models\OrmawaMember;
use App\Models\OrmawaProgram;
use Illuminate\Database\Seeder;

class OrmawaStructureSeeder extends Seeder
{
    public function run(): void
    {
        $structures = [
            'BEM Universitas Adzkia' => [
                ['name' => 'Kementerian Dalam Negeri', 'type' => 'Kementerian', 'description' => 'Menguatkan koordinasi dan tata kelola internal organisasi mahasiswa.', 'main_tasks' => 'Koordinasi kelembagaan, pendampingan ORMAWA, dan evaluasi administrasi.', 'program' => 'Forum Koordinasi ORMAWA'],
                ['name' => 'Kementerian Sosial Masyarakat', 'type' => 'Kementerian', 'description' => 'Menggerakkan kepedulian sosial mahasiswa.', 'main_tasks' => 'Pengabdian masyarakat, aksi sosial, dan respons kebencanaan.', 'program' => 'Adzkia Mengabdi'],
            ],
            'MPM Universitas Adzkia' => [
                ['name' => 'Komisi Legislasi', 'type' => 'Komisi', 'description' => 'Menyiapkan dan mengevaluasi regulasi kemahasiswaan.', 'main_tasks' => 'Perumusan aturan, kajian kebijakan, dan harmonisasi regulasi.', 'program' => 'Forum Legislasi Mahasiswa'],
                ['name' => 'Komisi Pengawasan', 'type' => 'Komisi', 'description' => 'Mengawasi akuntabilitas program organisasi mahasiswa.', 'main_tasks' => 'Monitoring program, evaluasi laporan, dan rekomendasi kelembagaan.', 'program' => 'Audit Kinerja ORMAWA'],
            ],
            'HIMA Informatika' => [
                ['name' => 'Divisi Akademik dan Teknologi', 'type' => 'Divisi', 'description' => 'Ruang pengembangan kompetensi akademik dan teknologi mahasiswa Informatika.', 'main_tasks' => 'Mengadakan kelas teknologi, komunitas belajar, dan persiapan kompetisi.', 'program' => 'Tech Learning Series'],
                ['name' => 'Divisi Kreatif dan Komunikasi', 'type' => 'Divisi', 'description' => 'Mengelola komunikasi, publikasi, dan identitas visual HIMA.', 'main_tasks' => 'Publikasi kegiatan, dokumentasi, dan pengelolaan media sosial.', 'program' => 'Informatics Creative Lab'],
            ],
            'UKM Seni' => [
                ['name' => 'Bidang Musik', 'type' => 'Bidang', 'description' => 'Wadah pengembangan minat dan bakat musik mahasiswa.', 'main_tasks' => 'Latihan rutin, produksi karya, dan penampilan musik.', 'program' => 'Adzkia Music Session'],
                ['name' => 'Bidang Tari dan Teater', 'type' => 'Bidang', 'description' => 'Wadah eksplorasi seni pertunjukan mahasiswa.', 'main_tasks' => 'Latihan, produksi pertunjukan, dan kolaborasi seni.', 'program' => 'Pentas Kolaborasi'],
            ],
        ];

        foreach ($structures as $ormawaName => $divisions) {
            $ormawa = Ormawa::where('nama', $ormawaName)->first();

            if (! $ormawa) {
                continue;
            }

            foreach ($divisions as $index => $item) {
                $division = OrmawaDivision::updateOrCreate(
                    ['ormawa_id' => $ormawa->id, 'name' => $item['name']],
                    [
                        'type' => $item['type'],
                        'description' => $item['description'],
                        'main_tasks' => $item['main_tasks'],
                        'featured_programs' => $item['program'],
                        'sort_order' => $index + 1,
                        'is_active' => true,
                    ],
                );

                OrmawaMember::updateOrCreate(
                    ['ormawa_id' => $ormawa->id, 'nim' => '26'.str_pad((string) $ormawa->id, 2, '0', STR_PAD_LEFT).str_pad((string) ($index + 1), 3, '0', STR_PAD_LEFT)],
                    [
                        'division_id' => $division->id,
                        'name' => $index === 0 ? 'Alya Rahmani' : 'Fikri Ramadhan',
                        'position' => 'Koordinator '.$item['type'],
                        'period' => '2025/2026',
                        'bio' => 'Mahasiswa aktif yang berfokus pada pengembangan program dan kolaborasi organisasi.',
                        'sort_order' => $index + 1,
                        'is_active' => true,
                    ],
                );

                OrmawaProgram::updateOrCreate(
                    ['ormawa_id' => $ormawa->id, 'name' => $item['program']],
                    [
                        'division_id' => $division->id,
                        'description' => 'Program unggulan yang mempertemukan pengembangan kapasitas, kolaborasi, dan dampak nyata bagi mahasiswa.',
                        'category' => 'unggulan',
                        'period' => '2025/2026',
                        'status' => $index === 0 ? 'ongoing' : 'planned',
                        'start_date' => now()->addWeeks($index + 1)->toDateString(),
                        'end_date' => now()->addWeeks($index + 3)->toDateString(),
                        'is_featured' => true,
                    ],
                );
            }
        }
    }
}
