<?php

namespace Database\Seeders;

use App\Models\Lpj;
use App\Models\ProgramKerja;
use App\Models\Proposal;
use App\Models\Rab;
use App\Models\RabItem;
use App\Models\User;
use Illuminate\Database\Seeder;

class ProposalRabLpjSeeder extends Seeder
{
    public function run(): void
    {
        $kemahasiswaan = User::where('email', 'kemahasiswaan@simormawa.test')->first();
        $mpm = User::where('email', 'mpm@simormawa.test')->first();

        ProgramKerja::with('ormawa')->orderBy('id')->get()->each(function (ProgramKerja $programKerja) use ($kemahasiswaan, $mpm): void {
            $isSelesai = $programKerja->status === 'Selesai';
            $isRevisionDemo = $programKerja->nama_program === 'Festival Seni Mahasiswa';
            $isDisetujui = $programKerja->status !== 'Berjalan' && ! $isRevisionDemo;
            $reviewer = $programKerja->ormawa?->jenis_ormawa === 'UKM' ? $mpm : $kemahasiswaan;
            $danaDiajukan = (float) $programKerja->estimasi_anggaran;
            $danaDisetujui = $isDisetujui ? $danaDiajukan * 0.9 : null;
            $proposalStatus = $isRevisionDemo ? 'Revisi' : ($isDisetujui ? 'Disetujui' : 'Dalam Review');
            $reviewNote = match (true) {
                $isRevisionDemo => 'Rincian kebutuhan panggung dan dokumentasi perlu diperjelas.',
                $isDisetujui => 'Proposal disetujui untuk pelaksanaan sesuai rencana kegiatan.',
                default => null,
            };

            $proposal = Proposal::create([
                'program_kerja_id' => $programKerja->id,
                'ormawa_id' => $programKerja->ormawa_id,
                'judul' => $programKerja->nama_program,
                'dana_diajukan' => $danaDiajukan,
                'dana_disetujui' => $danaDisetujui,
                'tanggal_kegiatan' => $programKerja->tanggal_mulai,
                'tujuan_kegiatan' => $programKerja->tujuan,
                'alasan_pengajuan_dana' => 'Dana diajukan untuk mendukung konsumsi peserta, ATK kegiatan, dokumentasi, dan kebutuhan teknis acara.',
                'file_proposal' => 'proposal/' . str($programKerja->nama_program)->slug() . '.pdf',
                'status' => $proposalStatus,
                'catatan_reviewer' => $reviewNote,
                'revisi_ke' => $isRevisionDemo ? 1 : 0,
                'submitted_at' => now()->subDays(12),
                'reviewed_at' => $reviewer ? now()->subDays(9) : null,
                'reviewed_by' => $reviewer?->id,
                'reviewed_by_role' => $reviewer?->roles()->value('name'),
                'approved_at' => $isDisetujui ? now()->subDays(9) : null,
                'revision_requested_at' => $isRevisionDemo ? now()->subDays(9) : null,
            ]);

            $rab = Rab::create([
                'program_kerja_id' => $programKerja->id,
                'proposal_id' => $proposal->id,
                'ormawa_id' => $programKerja->ormawa_id,
                'judul' => 'RAB ' . $programKerja->nama_program,
                'total_anggaran' => $danaDiajukan,
                'sumber_dana' => 'Dana Kemahasiswaan',
                'file_rab' => 'rab/' . str($programKerja->nama_program)->slug() . '.xlsx',
                'status' => $isDisetujui ? 'Disetujui' : 'Dalam Review',
                'catatan_reviewer' => $isDisetujui ? 'RAB disetujui dengan penyesuaian seperlunya.' : null,
                'submitted_at' => now()->subDays(11),
                'reviewed_at' => $reviewer ? now()->subDays(8) : null,
                'reviewed_by' => $reviewer?->id,
            ]);

            $this->createRabItems($rab, $danaDiajukan);

            Lpj::create([
                'program_kerja_id' => $programKerja->id,
                'proposal_id' => $proposal->id,
                'rab_id' => $rab->id,
                'ormawa_id' => $programKerja->ormawa_id,
                'judul' => 'LPJ ' . $programKerja->nama_program,
                'ringkasan_kegiatan' => 'Kegiatan dilaksanakan dengan melibatkan mahasiswa dan pengurus ORMAWA sesuai rencana.',
                'jumlah_peserta' => $isSelesai ? 120 : null,
                'realisasi_anggaran' => $isSelesai ? ($danaDisetujui ?? $danaDiajukan) * 0.95 : null,
                'kendala' => $isSelesai ? 'Koordinasi teknis perlu ditingkatkan pada sesi registrasi.' : null,
                'evaluasi' => $isSelesai ? 'Kegiatan berjalan baik dan perlu dilanjutkan dengan skala lebih luas.' : null,
                'file_lpj' => $isSelesai ? 'lpj/' . str($programKerja->nama_program)->slug() . '.pdf' : null,
                'file_bukti_pengeluaran' => $isSelesai ? 'lpj/bukti-' . str($programKerja->nama_program)->slug() . '.pdf' : null,
                'status' => $isSelesai ? 'Diterima' : 'Diajukan',
                'catatan_reviewer' => $isSelesai ? 'LPJ diterima sebagai arsip kegiatan.' : null,
                'submitted_at' => $isSelesai ? now()->subDays(2) : null,
                'reviewed_at' => $isSelesai ? now()->subDay() : null,
                'reviewed_by' => $isSelesai ? $reviewer?->id : null,
            ]);
        });
    }

    private function createRabItems(Rab $rab, float $total): void
    {
        $items = [
            ['Konsumsi peserta dan panitia', 'Konsumsi', 50, 'paket', $total * 0.45 / 50],
            ['ATK dan perlengkapan kegiatan', 'ATK', 1, 'paket', $total * 0.25],
            ['Dokumentasi dan publikasi', 'Dokumentasi', 1, 'paket', $total * 0.30],
        ];

        foreach ($items as [$nama, $kategori, $jumlah, $satuan, $harga]) {
            RabItem::create([
                'rab_id' => $rab->id,
                'nama_item' => $nama,
                'kategori' => $kategori,
                'jumlah' => $jumlah,
                'satuan' => $satuan,
                'harga_satuan' => round($harga, 2),
                'keterangan' => 'Data dummy demo lokal.',
            ]);
        }
    }
}
