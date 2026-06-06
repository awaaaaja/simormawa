<?php

namespace App\Filament\Support;

class SimOrmawaOptions
{
    public static function jenisOrmawa(): array
    {
        return [
            'BEM' => 'BEM',
            'MPM' => 'MPM',
            'HIMA/HMPS' => 'HIMA/HMPS',
            'UKM' => 'UKM',
            'Komunitas' => 'Komunitas',
            'Lembaga Semi Otonom' => 'Lembaga Semi Otonom',
        ];
    }

    public static function programKerjaStatus(): array
    {
        return [
            'Draft' => 'Draft',
            'Direncanakan' => 'Direncanakan',
            'Diajukan' => 'Diajukan',
            'Disetujui' => 'Disetujui',
            'Berjalan' => 'Berjalan',
            'Selesai' => 'Selesai',
            'Ditunda' => 'Ditunda',
            'Dibatalkan' => 'Dibatalkan',
        ];
    }

    public static function proposalStatus(): array
    {
        return [
            'Draft' => 'Draft',
            'Diajukan' => 'Diajukan',
            'Dalam Review' => 'Dalam Review',
            'Revisi' => 'Revisi',
            'Disetujui' => 'Disetujui',
            'Ditolak' => 'Ditolak',
            'Dibatalkan' => 'Dibatalkan',
        ];
    }

    public static function rabStatus(): array
    {
        return [
            'Draft' => 'Draft',
            'Diajukan' => 'Diajukan',
            'Dalam Review' => 'Dalam Review',
            'Revisi' => 'Revisi',
            'Disetujui' => 'Disetujui',
            'Ditolak' => 'Ditolak',
        ];
    }

    public static function lpjStatus(): array
    {
        return [
            'Belum Upload' => 'Belum Upload',
            'Draft' => 'Draft',
            'Diajukan' => 'Diajukan',
            'Dalam Review' => 'Dalam Review',
            'Revisi' => 'Revisi',
            'Diterima' => 'Diterima',
            'Ditolak' => 'Ditolak',
        ];
    }

    public static function aspirasiKategori(): array
    {
        return [
            'Kritik' => 'Kritik',
            'Saran' => 'Saran',
            'Pengaduan' => 'Pengaduan',
            'Rekomendasi' => 'Rekomendasi',
            'Laporan Fasilitas' => 'Laporan Fasilitas',
            'Isu Akademik' => 'Isu Akademik',
            'Isu Organisasi' => 'Isu Organisasi',
            'Isu Kemahasiswaan' => 'Isu Kemahasiswaan',
        ];
    }

    public static function aspirasiStatus(): array
    {
        return [
            'Masuk' => 'Masuk',
            'Diverifikasi' => 'Diverifikasi',
            'Diproses' => 'Diproses',
            'Ditindaklanjuti' => 'Ditindaklanjuti',
            'Selesai' => 'Selesai',
            'Ditolak' => 'Ditolak',
        ];
    }

    public static function dokumenAkses(): array
    {
        return [
            'Public' => 'Public',
            'Internal ORMAWA' => 'Internal ORMAWA',
            'BEM' => 'BEM',
            'MPM' => 'MPM',
            'Kemahasiswaan' => 'Kemahasiswaan',
            'Super Admin' => 'Super Admin',
        ];
    }

    public static function beritaKategori(): array
    {
        return [
            'Kegiatan ORMAWA' => 'Kegiatan ORMAWA',
            'Prestasi Mahasiswa' => 'Prestasi Mahasiswa',
            'Pengumuman' => 'Pengumuman',
            'Artikel Mahasiswa' => 'Artikel Mahasiswa',
            'Agenda Kampus' => 'Agenda Kampus',
            'Rilis Resmi KM' => 'Rilis Resmi KM',
        ];
    }

    public static function kalenderStatus(): array
    {
        return [
            'Direncanakan' => 'Direncanakan',
            'Disetujui' => 'Disetujui',
            'Berjalan' => 'Berjalan',
            'Selesai' => 'Selesai',
            'Dibatalkan' => 'Dibatalkan',
        ];
    }

    public static function statusColor(?string $state): string
    {
        return match ($state) {
            'Aktif', 'Disetujui', 'Diterima', 'Selesai', 'Publikasi' => 'success',
            'Diajukan', 'Direncanakan', 'Dalam Review', 'Diproses', 'Ditindaklanjuti', 'Berjalan' => 'info',
            'Revisi', 'Ditunda', 'Diverifikasi', 'Masuk' => 'warning',
            'Ditolak', 'Dibatalkan' => 'danger',
            default => 'gray',
        };
    }
}
