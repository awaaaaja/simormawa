<?php

namespace Database\Seeders;

use App\Models\Dokumen;
use App\Models\Lpj;
use App\Models\Proposal;
use App\Models\Rab;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class DemoFileSeeder extends Seeder
{
    public function run(): void
    {
        Proposal::query()
            ->whereNotNull('file_proposal')
            ->pluck('file_proposal')
            ->each(fn (string $path): bool => $this->putPdf('private', $path, 'Proposal Demo SIM ORMAWA'));

        Rab::query()
            ->whereNotNull('file_rab')
            ->pluck('file_rab')
            ->each(fn (string $path): bool => str($path)->endsWith('.xlsx')
                ? $this->putSpreadsheet('private', $path, 'RAB Demo SIM ORMAWA')
                : $this->putPdf('private', $path, 'RAB Demo SIM ORMAWA'));

        Lpj::query()
            ->whereNotNull('file_lpj')
            ->pluck('file_lpj')
            ->each(fn (string $path): bool => $this->putPdf('private', $path, 'LPJ Demo SIM ORMAWA'));

        Lpj::query()
            ->whereNotNull('file_bukti_pengeluaran')
            ->pluck('file_bukti_pengeluaran')
            ->each(fn (string $path): bool => $this->putPdf('private', $path, 'Bukti Pengeluaran Demo SIM ORMAWA'));

        Dokumen::query()
            ->whereNotNull('file')
            ->where('akses', 'Public')
            ->pluck('file')
            ->each(fn (string $path): bool => str($path)->endsWith('.xlsx')
                ? $this->putSpreadsheet('public', $path, 'Dokumen Publik Demo SIM ORMAWA')
                : $this->putPdf('public', $path, 'Dokumen Publik Demo SIM ORMAWA'));
    }

    private function putPdf(string $disk, string $path, string $title): bool
    {
        return Storage::disk($disk)->put($path, $this->pdfContent($title));
    }

    private function putSpreadsheet(string $disk, string $path, string $title): bool
    {
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Demo');
        $sheet->fromArray([
            ['SIM ORMAWA KM Universitas Adzkia'],
            [$title],
            ['File dummy ini dibuat otomatis oleh seeder demo lokal.'],
        ]);

        $temporaryPath = tempnam(sys_get_temp_dir(), 'sim-ormawa-xlsx-');
        (new Xlsx($spreadsheet))->save($temporaryPath);
        $contents = file_get_contents($temporaryPath);
        @unlink($temporaryPath);

        return Storage::disk($disk)->put($path, $contents);
    }

    private function pdfContent(string $title): string
    {
        $safeTitle = str_replace(['\\', '(', ')'], ['\\\\', '\(', '\)'], $title);

        return "%PDF-1.4\n"
            ."1 0 obj << /Type /Catalog /Pages 2 0 R >> endobj\n"
            ."2 0 obj << /Type /Pages /Kids [3 0 R] /Count 1 >> endobj\n"
            ."3 0 obj << /Type /Page /Parent 2 0 R /MediaBox [0 0 595 842] /Contents 4 0 R /Resources << /Font << /F1 5 0 R >> >> >> endobj\n"
            ."4 0 obj << /Length 96 >> stream\n"
            ."BT /F1 18 Tf 72 760 Td ({$safeTitle}) Tj /F1 11 Tf 0 -28 Td (Dokumen dummy untuk demo lokal SIM ORMAWA.) Tj ET\n"
            ."endstream endobj\n"
            ."5 0 obj << /Type /Font /Subtype /Type1 /BaseFont /Helvetica >> endobj\n"
            ."xref\n0 6\n0000000000 65535 f \n"
            ."trailer << /Root 1 0 R /Size 6 >>\nstartxref\n512\n%%EOF\n";
    }
}
