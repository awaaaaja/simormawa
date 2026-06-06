<?php

namespace Database\Seeders;

use App\Models\Ormawa;
use App\Models\User;
use Illuminate\Database\Seeder;

class OrmawaSeedeer extends Seeder
{
    public function run(): void
    {
        $items = [
            [
                'nama' => 'BEM Universitas Adzkia',
                'jenis_ormawa' => 'BEM',
                'ketua' => 'Rafi Maulana',
                'deskripsi' => 'BEM Universitas Adzkia menjadi motor koordinasi kegiatan mahasiswa lintas program studi dan penghubung aspirasi mahasiswa dengan pihak kampus.',
                'visi' => 'Mewujudkan eksekutif mahasiswa yang kolaboratif, responsif, dan berdampak bagi seluruh mahasiswa Universitas Adzkia.',
                'misi' => 'Menguatkan sinergi ORMAWA, mengawal aspirasi mahasiswa, serta menghadirkan program kerja yang edukatif dan inklusif.',
            ],
            [
                'nama' => 'MPM Universitas Adzkia',
                'jenis_ormawa' => 'MPM',
                'ketua' => 'Nadia Putri',
                'deskripsi' => 'MPM Universitas Adzkia menjalankan fungsi legislasi, pengawasan, dan penyaluran aspirasi mahasiswa secara terstruktur.',
                'visi' => 'Menjadi lembaga legislatif mahasiswa yang kritis, transparan, dan akuntabel.',
                'misi' => 'Mengawasi pelaksanaan program ORMAWA, menampung aspirasi, serta mendorong tata kelola organisasi yang tertib.',
            ],
            [
                'nama' => 'HIMA Informatika',
                'jenis_ormawa' => 'HIMA/HMPS',
                'program_studi' => 'Informatika',
                'ketua' => 'Fauzan Hakim',
                'deskripsi' => 'HIMA Informatika mewadahi mahasiswa Informatika dalam kegiatan akademik, teknologi, kompetisi, dan pengembangan skill digital.',
                'visi' => 'Menjadi himpunan yang adaptif dan produktif dalam pengembangan kompetensi teknologi.',
                'misi' => 'Menyelenggarakan pelatihan, komunitas belajar, kompetisi, dan kolaborasi industri untuk mahasiswa Informatika.',
            ],
            [
                'nama' => 'HIMA PGSD',
                'jenis_ormawa' => 'HIMA/HMPS',
                'program_studi' => 'PGSD',
                'ketua' => 'Aulia Rahmadani',
                'deskripsi' => 'HIMA PGSD mendukung pengembangan calon pendidik sekolah dasar melalui kegiatan akademik, pengabdian, dan kreativitas pembelajaran.',
                'visi' => 'Menjadi wadah mahasiswa PGSD yang pedagogis, kreatif, dan peduli pendidikan dasar.',
                'misi' => 'Mengembangkan pelatihan media ajar, kegiatan literasi, dan pengabdian pendidikan di sekolah maupun masyarakat.',
            ],
            [
                'nama' => 'HIMA Kewirausahaan',
                'jenis_ormawa' => 'HIMA/HMPS',
                'program_studi' => 'Kewirausahaan',
                'ketua' => 'Dimas Pratama',
                'deskripsi' => 'HIMA Kewirausahaan mendorong budaya inovasi, bisnis mahasiswa, dan praktik kewirausahaan berbasis proyek.',
                'visi' => 'Membentuk mahasiswa yang inovatif, mandiri, dan berjiwa wirausaha.',
                'misi' => 'Mengadakan inkubasi ide bisnis, bazar mahasiswa, mentoring bisnis, dan kolaborasi UMKM.',
            ],
            [
                'nama' => 'UKM Seni',
                'jenis_ormawa' => 'UKM',
                'ketua' => 'Salsa Amalia',
                'deskripsi' => 'UKM Seni menjadi ruang ekspresi mahasiswa dalam bidang musik, tari, teater, desain, dan kegiatan kreatif kampus.',
                'visi' => 'Menjadi UKM yang aktif mengembangkan kreativitas dan apresiasi seni mahasiswa.',
                'misi' => 'Menyelenggarakan latihan rutin, pentas seni, kolaborasi kreatif, dan dokumentasi karya mahasiswa.',
            ],
            [
                'nama' => 'UKM Olahraga',
                'jenis_ormawa' => 'UKM',
                'ketua' => 'Yoga Saputra',
                'deskripsi' => 'UKM Olahraga mewadahi minat dan bakat mahasiswa dalam berbagai cabang olahraga serta pembinaan prestasi non-akademik.',
                'visi' => 'Mewujudkan mahasiswa yang sehat, sportif, dan berprestasi.',
                'misi' => 'Membina latihan rutin, turnamen internal, dan delegasi lomba olahraga antar kampus.',
            ],
            [
                'nama' => 'Komunitas Digital Kreatif',
                'jenis_ormawa' => 'Komunitas',
                'ketua' => 'Mira Oktaviani',
                'deskripsi' => 'Komunitas Digital Kreatif mengembangkan minat mahasiswa dalam konten digital, desain visual, fotografi, dan produksi media.',
                'visi' => 'Menjadi komunitas kreatif yang produktif dan relevan dengan kebutuhan digital kampus.',
                'misi' => 'Mengadakan kelas kreatif, produksi konten, dokumentasi kegiatan, dan kolaborasi publikasi ORMAWA.',
            ],
        ];

        foreach ($items as $item) {
            Ormawa::updateOrCreate(
                ['nama' => $item['nama']],
                [
                    ...$item,
                    'fakultas' => null,
                    'program_studi' => $item['program_studi'] ?? null,
                    'kontak' => '0812-0000-'.str_pad((string) random_int(1000, 9999), 4, '0', STR_PAD_LEFT),
                    'email' => str($item['nama'])->slug('.').'@simormawa.test',
                    'instagram' => '@'.str($item['nama'])->slug(''),
                    'periode' => '2025/2026',
                    'status' => true,
                    'name' => $item['nama'],
                    'type' => $item['jenis_ormawa'],
                    'short_description' => $item['deskripsi'],
                    'description' => $item['deskripsi'],
                    'vision' => $item['visi'],
                    'mission' => $item['misi'],
                    'objectives' => 'Membangun organisasi yang tertib, inklusif, kolaboratif, dan memberi dampak nyata bagi mahasiswa.',
                    'address' => 'Universitas Adzkia, Padang, Sumatera Barat',
                    'phone' => '0812-0000-'.str_pad((string) random_int(1000, 9999), 4, '0', STR_PAD_LEFT),
                    'website' => 'https://simormawa.test/ormawa/'.str($item['nama'])->slug(),
                    'is_active' => true,
                ],
            );
        }

        User::where('email', 'bem@simormawa.test')
            ->update(['ormawa_id' => Ormawa::where('nama', 'BEM Universitas Adzkia')->value('id')]);

        User::where('email', 'hima@simormawa.test')
            ->update(['ormawa_id' => Ormawa::where('nama', 'HIMA Informatika')->value('id')]);

        User::where('email', 'ukm@simormawa.test')
            ->update(['ormawa_id' => Ormawa::where('nama', 'UKM Seni')->value('id')]);

        User::where('email', 'admin_bem_ormawa@simormawa.test')
            ->update(['ormawa_id' => Ormawa::where('nama', 'BEM Universitas Adzkia')->value('id')]);

        User::where('email', 'admin_mpm_ormawa@simormawa.test')
            ->update(['ormawa_id' => Ormawa::where('nama', 'MPM Universitas Adzkia')->value('id')]);
    }
}
