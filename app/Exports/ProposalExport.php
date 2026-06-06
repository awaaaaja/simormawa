<?php

namespace App\Exports;

use App\Models\Proposal;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

class ProposalExport
{
    public function __construct(
        private readonly ?User $user = null,
    ) {}

    public function query(): Builder
    {
        $query = Proposal::query()->with(['ormawa', 'programKerja', 'reviewer']);

        if ($this->user?->isAdminOrmawa()) {
            $query->where('ormawa_id', $this->user->ormawa_id);
        } elseif (! $this->user?->hasAnyRole(['super_admin', 'kemahasiswaan', 'lkpka', 'mpm'])) {
            $query->whereRaw('1 = 0');
        }

        return $query;
    }

    public function rows(): Collection
    {
        return $this->query()
            ->orderByDesc('submitted_at')
            ->orderByDesc('created_at')
            ->get()
            ->values()
            ->map(fn (Proposal $proposal, int $index): array => [
                'No' => $index + 1,
                'Nomor Pengajuan' => $proposal->nomor_pengajuan,
                'Judul Proposal' => $proposal->judul,
                'ORMAWA' => $proposal->ormawa?->nama,
                'Program Kerja' => $proposal->programKerja?->nama_program,
                'Dana Diajukan' => (float) $proposal->dana_diajukan,
                'Dana Disetujui' => (float) $proposal->dana_disetujui,
                'Status' => $proposal->status,
                'Revisi Ke' => $proposal->revisi_ke,
                'Reviewer' => $proposal->reviewer?->name,
                'Role Reviewer' => $proposal->reviewed_by_role,
                'Catatan Reviewer' => $proposal->catatan_reviewer,
                'Tanggal Diajukan' => $proposal->submitted_at?->format('Y-m-d H:i:s'),
                'Tanggal Review' => $proposal->reviewed_at?->format('Y-m-d H:i:s'),
            ]);
    }

    public function summary(): array
    {
        $query = $this->query();

        return [
            'total_proposal' => (clone $query)->count(),
            'total_dana_diajukan' => (clone $query)->sum('dana_diajukan'),
            'total_dana_disetujui' => (clone $query)->sum('dana_disetujui'),
            'jumlah_disetujui' => (clone $query)->where('status', 'Disetujui')->count(),
            'jumlah_ditolak' => (clone $query)->where('status', 'Ditolak')->count(),
            'jumlah_revisi' => (clone $query)->where('status', 'Revisi')->count(),
        ];
    }
}
