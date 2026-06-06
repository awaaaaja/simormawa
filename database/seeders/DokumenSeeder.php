<?php

namespace Database\Seeders;

use App\Models\Dokumen;
use App\Models\User;
use Illuminate\Database\Seeder;

class DokumenSeeder extends Seeder
{
    public function run(): void
    {
        $uploader = User::where('email', 'superadmin@simormawa.test')->first();
        $items = [
            ['judul' => 'Template Proposal', 'kategori' => 'Template', 'file' => 'dokumen/template-proposal.pdf'],
            ['judul' => 'Template RAB', 'kategori' => 'Template', 'file' => 'dokumen/template-rab.xlsx'],
            ['judul' => 'Template LPJ', 'kategori' => 'Template', 'file' => 'dokumen/template-lpj.pdf'],
            ['judul' => 'Pedoman Administrasi ORMAWA', 'kategori' => 'Pedoman', 'file' => 'dokumen/pedoman-administrasi-ormawa.pdf'],
            ['judul' => 'Daftar ORMAWA Aktif 2025/2026', 'kategori' => 'Laporan Public', 'file' => 'dokumen/daftar-ormawa-aktif-2025-2026.pdf'],
        ];

        foreach ($items as $item) {
            Dokumen::create([
                ...$item,
                'akses' => 'Public',
                'deskripsi' => 'Dokumen publik dummy untuk demo lokal SIM ORMAWA.',
                'uploaded_by' => $uploader?->id,
            ]);
        }
    }
}
