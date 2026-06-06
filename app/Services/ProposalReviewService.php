<?php

namespace App\Services;

use App\Models\Proposal;
use App\Models\User;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ProposalReviewService
{
    /**
     * @throws AuthorizationException
     * @throws ValidationException
     */
    public function submitProposal(Proposal $proposal, User $user): Proposal
    {
        if ($user->isAdminOrmawa() && $proposal->ormawa_id !== $user->ormawa_id) {
            throw new AuthorizationException('Admin ORMAWA hanya dapat mengajukan proposal milik ORMAWA sendiri.');
        }

        if (! $user->hasAnyRole(['super_admin', 'admin_ormawa'])) {
            throw new AuthorizationException('Anda tidak memiliki akses untuk mengajukan proposal.');
        }

        if (! $proposal->isEditableByOrmawa()) {
            throw ValidationException::withMessages([
                'status' => 'Proposal hanya dapat diajukan dari status Draft atau Revisi.',
            ]);
        }

        if (blank($proposal->dana_diajukan)) {
            throw ValidationException::withMessages([
                'dana_diajukan' => 'Nominal dana yang diajukan wajib diisi.',
            ]);
        }

        if (blank($proposal->file_proposal)) {
            throw ValidationException::withMessages([
                'file_proposal' => 'File proposal wajib diunggah sebelum diajukan.',
            ]);
        }

        return DB::transaction(function () use ($proposal, $user): Proposal {
            $proposal->markAsSubmitted();

            return $proposal->refresh();
        });
    }

    /**
     * @throws AuthorizationException
     * @throws ValidationException
     */
    public function reviewProposal(Proposal $proposal, User $reviewer, string $statusBaru, ?string $catatan, ?float $danaDisetujui = null): Proposal
    {
        if (! $proposal->canBeReviewedBy($reviewer)) {
            throw new AuthorizationException('Hanya Super Admin, LKPKA/Kemahasiswaan, atau MPM yang dapat mereview proposal.');
        }

        if (! in_array($statusBaru, ['Dalam Review', 'Revisi', 'Disetujui', 'Ditolak'], true)) {
            throw ValidationException::withMessages([
                'status' => 'Status review tidak valid.',
            ]);
        }

        if ($statusBaru === 'Disetujui') {
            if ($danaDisetujui === null) {
                throw ValidationException::withMessages([
                    'dana_disetujui' => 'Dana disetujui wajib diisi saat menyetujui proposal.',
                ]);
            }

            if (! $reviewer->isSuperAdmin() && (float) $danaDisetujui > (float) $proposal->dana_diajukan) {
                throw ValidationException::withMessages([
                    'dana_disetujui' => 'Dana disetujui tidak boleh melebihi dana diajukan, kecuali oleh Super Admin.',
                ]);
            }
        }

        if (in_array($statusBaru, ['Revisi', 'Ditolak'], true) && blank($catatan)) {
            throw ValidationException::withMessages([
                'catatan_reviewer' => 'Catatan wajib diisi untuk revisi atau penolakan proposal.',
            ]);
        }

        return DB::transaction(function () use ($proposal, $reviewer, $statusBaru, $catatan, $danaDisetujui): Proposal {
            $reviewedByRole = $reviewer->roles()->value('name');

            $proposal->forceFill([
                'reviewed_by' => $reviewer->id,
                'reviewed_by_role' => $reviewedByRole,
                'catatan_reviewer' => $catatan,
                'reviewed_at' => now(),
            ]);

            match ($statusBaru) {
                'Dalam Review' => $proposal->forceFill([
                    'status' => 'Dalam Review',
                ])->save(),
                'Revisi' => $proposal->forceFill([
                    'status' => 'Revisi',
                    'revisi_ke' => $proposal->revisi_ke + 1,
                    'revision_requested_at' => now(),
                ])->save(),
                'Disetujui' => $proposal->forceFill([
                    'status' => 'Disetujui',
                    'dana_disetujui' => $danaDisetujui,
                    'approved_at' => now(),
                ])->save(),
                'Ditolak' => $proposal->forceFill([
                    'status' => 'Ditolak',
                    'rejected_at' => now(),
                ])->save(),
            };

            return $proposal->refresh();
        });
    }

    public function cancelProposal(Proposal $proposal, User $user): Proposal
    {
        if ($user->isAdminOrmawa() && $proposal->ormawa_id !== $user->ormawa_id) {
            throw new AuthorizationException('Admin ORMAWA hanya dapat membatalkan proposal milik ORMAWA sendiri.');
        }

        if (! $proposal->isEditableByOrmawa()) {
            throw ValidationException::withMessages([
                'status' => 'Proposal hanya dapat dibatalkan dari status Draft atau Revisi.',
            ]);
        }

        return DB::transaction(function () use ($proposal, $user): Proposal {
            $proposal->forceFill(['status' => 'Dibatalkan'])->save();

            return $proposal->refresh();
        });
    }
}
