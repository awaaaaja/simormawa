<?php

namespace App\Http\Controllers;

use App\Exports\ProposalExport;
use App\Models\Lpj;
use App\Models\Ormawa;
use App\Models\ProgramKerja;
use App\Models\Proposal;
use App\Models\Rab;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Gate;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class ExportController extends Controller
{
    public function exportOrmawaExcel(): mixed
    {
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('ORMAWA');

        $headings = ['No', 'Nama', 'Jenis', 'Fakultas', 'Program Studi', 'Ketua', 'Kontak', 'Email', 'Periode', 'Status'];
        $rows = Ormawa::query()
            ->orderBy('jenis_ormawa')
            ->orderBy('nama')
            ->get()
            ->values()
            ->map(fn (Ormawa $ormawa, int $index): array => [
                $index + 1,
                $ormawa->nama,
                $ormawa->jenis_ormawa,
                $ormawa->fakultas,
                $ormawa->program_studi,
                $ormawa->ketua,
                $ormawa->kontak,
                $ormawa->email,
                $ormawa->periode,
                $ormawa->status ? 'Aktif' : 'Tidak Aktif',
            ])
            ->all();

        $sheet->fromArray($headings, null, 'A1');
        $sheet->fromArray($rows, null, 'A2');
        $sheet->getStyle('A1:J1')->getFont()->setBold(true);
        foreach (range('A', 'J') as $column) {
            $sheet->getColumnDimension($column)->setAutoSize(true);
        }

        return $this->downloadSpreadsheet($spreadsheet, 'export-ormawa-' . now()->format('Ymd-His') . '.xlsx');
    }

    public function exportProgramKerjaPdf(): Response
    {
        return Pdf::loadView('exports.program-kerja-pdf', [
            'programKerjas' => ProgramKerja::with('ormawa')->orderByDesc('tanggal_mulai')->get(),
            'printedBy' => auth()->user()?->name,
        ])->download('laporan-program-kerja-' . now()->format('Ymd-His') . '.pdf');
    }

    public function exportRekapExcel(): mixed
    {
        $spreadsheet = new Spreadsheet();
        $summarySheet = $spreadsheet->getActiveSheet();
        $summarySheet->setTitle('Ringkasan');
        $summarySheet->fromArray([
            ['Metrik', 'Total'],
            ['ORMAWA Aktif', Ormawa::where('status', true)->count()],
            ['Program Kerja', ProgramKerja::count()],
            ['Proposal', Proposal::count()],
            ['RAB', Rab::count()],
            ['LPJ', Lpj::count()],
        ], null, 'A1');
        $summarySheet->getStyle('A1:B1')->getFont()->setBold(true);

        $proposalSheet = $spreadsheet->createSheet();
        $proposalSheet->setTitle('Proposal');
        $proposalSheet->fromArray(['Nomor', 'Judul', 'ORMAWA', 'Dana Diajukan', 'Dana Disetujui', 'Status'], null, 'A1');
        $proposalSheet->fromArray(Proposal::with('ormawa')->get()->map(fn (Proposal $proposal): array => [
            $proposal->nomor_pengajuan,
            $proposal->judul,
            $proposal->ormawa?->nama,
            (float) $proposal->dana_diajukan,
            (float) $proposal->dana_disetujui,
            $proposal->status,
        ])->all(), null, 'A2');

        $programSheet = $spreadsheet->createSheet();
        $programSheet->setTitle('Program Kerja');
        $programSheet->fromArray(['Nama Program', 'ORMAWA', 'Tanggal Mulai', 'Status', 'Estimasi Anggaran'], null, 'A1');
        $programSheet->fromArray(ProgramKerja::with('ormawa')->get()->map(fn (ProgramKerja $programKerja): array => [
            $programKerja->nama_program,
            $programKerja->ormawa?->nama,
            $programKerja->tanggal_mulai?->format('Y-m-d'),
            $programKerja->status,
            (float) $programKerja->estimasi_anggaran,
        ])->all(), null, 'A2');

        foreach ($spreadsheet->getAllSheets() as $sheet) {
            foreach (range('A', 'F') as $column) {
                $sheet->getColumnDimension($column)->setAutoSize(true);
            }
        }

        return $this->downloadSpreadsheet($spreadsheet, 'rekap-sim-ormawa-' . now()->format('Ymd-His') . '.xlsx');
    }

    public function exportProposalExcel(): mixed
    {
        Gate::authorize('export-proposals');

        $export = new ProposalExport(auth()->user());
        $rows = $export->rows()->toArray();
        $summary = $export->summary();
        $spreadsheet = new Spreadsheet();
        $proposalSheet = $spreadsheet->getActiveSheet();
        $proposalSheet->setTitle('Proposal');

        $headings = array_keys($rows[0] ?? [
            'No' => null,
            'Nomor Pengajuan' => null,
            'Judul Proposal' => null,
            'ORMAWA' => null,
            'Program Kerja' => null,
            'Dana Diajukan' => null,
            'Dana Disetujui' => null,
            'Status' => null,
            'Revisi Ke' => null,
            'Reviewer' => null,
            'Role Reviewer' => null,
            'Catatan Reviewer' => null,
            'Tanggal Diajukan' => null,
            'Tanggal Review' => null,
        ]);

        $proposalSheet->fromArray($headings, null, 'A1');
        $proposalSheet->fromArray(array_map('array_values', $rows), null, 'A2');
        $proposalSheet->getStyle('A1:N1')->getFont()->setBold(true);

        $summarySheet = $spreadsheet->createSheet();
        $summarySheet->setTitle('Ringkasan');
        $summarySheet->fromArray([
            ['Total Proposal', $summary['total_proposal']],
            ['Total Dana Diajukan', $summary['total_dana_diajukan']],
            ['Total Dana Disetujui', $summary['total_dana_disetujui']],
            ['Jumlah Disetujui', $summary['jumlah_disetujui']],
            ['Jumlah Ditolak', $summary['jumlah_ditolak']],
            ['Jumlah Revisi', $summary['jumlah_revisi']],
        ]);

        return $this->downloadSpreadsheet($spreadsheet, 'laporan-proposal-' . now()->format('Ymd-His') . '.xlsx');
    }

    public function exportProposalPdf(): Response
    {
        Gate::authorize('export-proposals');

        $export = new ProposalExport(auth()->user());

        return Pdf::loadView('exports.proposal-pdf', [
            'rows' => $export->rows(),
            'summary' => $export->summary(),
            'printedBy' => auth()->user()?->name,
        ])->download('laporan-proposal-' . now()->format('Ymd-His') . '.pdf');
    }

    private function downloadSpreadsheet(Spreadsheet $spreadsheet, string $fileName): mixed
    {
        $path = storage_path('app/' . $fileName);

        (new Xlsx($spreadsheet))->save($path);

        return response()->download($path, $fileName)->deleteFileAfterSend();
    }
}
