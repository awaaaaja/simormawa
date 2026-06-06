<?php

namespace Database\Seeders;

use App\Models\Proposal;
use App\Models\ReviewLog;
use App\Models\User;
use Illuminate\Database\Seeder;

class ProposalReviewLogSeeder extends Seeder
{
    public function run(): void
    {
        $proposalIds = Proposal::query()->pluck('id');

        if ($proposalIds->isEmpty()) {
            return;
        }

        ReviewLog::query()
            ->where('reviewable_type', Proposal::class)
            ->whereIn('reviewable_id', $proposalIds)
            ->delete();

        Proposal::with(['ormawa', 'reviewer'])
            ->orderBy('id')
            ->get()
            ->each(function (Proposal $proposal): void {
                $submitter = User::role('admin_ormawa')
                    ->where('ormawa_id', $proposal->ormawa_id)
                    ->first();
                $reviewer = $proposal->reviewer;
                $submittedAt = $proposal->submitted_at ?? $proposal->created_at;

                $this->log(
                    proposal: $proposal,
                    userId: $submitter?->id,
                    previous: 'Draft',
                    next: 'Diajukan',
                    note: 'Proposal diajukan oleh admin ORMAWA untuk proses review.',
                    at: $submittedAt,
                );

                if (! in_array($proposal->status, ['Dalam Review', 'Revisi', 'Disetujui', 'Ditolak'], true)) {
                    return;
                }

                $reviewStartedAt = ($proposal->reviewed_at ?? $submittedAt)->copy()->subHours(2);

                $this->log(
                    proposal: $proposal,
                    userId: $reviewer?->id,
                    previous: 'Diajukan',
                    next: 'Dalam Review',
                    note: 'Reviewer mulai memeriksa kelengkapan proposal.',
                    at: $reviewStartedAt,
                );

                if ($proposal->status === 'Revisi') {
                    $this->log(
                        proposal: $proposal,
                        userId: $reviewer?->id,
                        previous: 'Dalam Review',
                        next: 'Revisi',
                        note: $proposal->catatan_reviewer ?: 'Proposal dikembalikan untuk perbaikan.',
                        at: $proposal->revision_requested_at ?? $proposal->reviewed_at ?? $reviewStartedAt->copy()->addHour(),
                    );
                }

                if ($proposal->status === 'Disetujui') {
                    $this->log(
                        proposal: $proposal,
                        userId: $reviewer?->id,
                        previous: 'Dalam Review',
                        next: 'Disetujui',
                        note: $proposal->catatan_reviewer ?: 'Proposal disetujui.',
                        at: $proposal->approved_at ?? $proposal->reviewed_at ?? $reviewStartedAt->copy()->addHour(),
                    );
                }

                if ($proposal->status === 'Ditolak') {
                    $this->log(
                        proposal: $proposal,
                        userId: $reviewer?->id,
                        previous: 'Dalam Review',
                        next: 'Ditolak',
                        note: $proposal->catatan_reviewer ?: 'Proposal ditolak setelah proses review.',
                        at: $proposal->rejected_at ?? $proposal->reviewed_at ?? $reviewStartedAt->copy()->addHour(),
                    );
                }
            });
    }

    private function log(
        Proposal $proposal,
        ?int $userId,
        ?string $previous,
        string $next,
        string $note,
        mixed $at,
    ): void {
        ReviewLog::unguarded(function () use ($proposal, $userId, $previous, $next, $note, $at): void {
            ReviewLog::create([
                'user_id' => $userId,
                'reviewable_type' => Proposal::class,
                'reviewable_id' => $proposal->id,
                'status_sebelumnya' => $previous,
                'status_baru' => $next,
                'catatan' => $note,
                'created_at' => $at,
                'updated_at' => $at,
            ]);
        });
    }
}
