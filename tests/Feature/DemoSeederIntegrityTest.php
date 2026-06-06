<?php

namespace Tests\Feature;

use App\Models\Dokumen;
use App\Models\Lpj;
use App\Models\Proposal;
use App\Models\Rab;
use App\Models\ReviewLog;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Tests\TestCase;

class DemoSeederIntegrityTest extends TestCase
{
    use RefreshDatabase;

    public function test_demo_seeders_create_physical_files_for_seeded_paths(): void
    {
        Storage::fake('private');
        Storage::fake('public');

        $this->seed(DatabaseSeeder::class);

        Proposal::query()->pluck('file_proposal')->each(
            fn (?string $path) => $path ? $this->assertTrue(Storage::disk('private')->exists($path), $path) : null,
        );
        Rab::query()->pluck('file_rab')->each(
            fn (?string $path) => $path ? $this->assertTrue(Storage::disk('private')->exists($path), $path) : null,
        );
        Lpj::query()->pluck('file_lpj')->each(
            fn (?string $path) => $path ? $this->assertTrue(Storage::disk('private')->exists($path), $path) : null,
        );
        Lpj::query()->pluck('file_bukti_pengeluaran')->each(
            fn (?string $path) => $path ? $this->assertTrue(Storage::disk('private')->exists($path), $path) : null,
        );
        Dokumen::query()->where('akses', 'Public')->pluck('file')->each(
            fn (?string $path) => $path ? $this->assertTrue(Storage::disk('public')->exists($path), $path) : null,
        );
    }

    public function test_private_demo_file_is_forbidden_for_guest_and_available_to_authorized_user(): void
    {
        Storage::fake('private');
        Storage::fake('public');

        $this->seed(DatabaseSeeder::class);

        $proposal = Proposal::query()->whereNotNull('file_proposal')->firstOrFail();
        $path = Str::after($proposal->file_proposal, 'proposal/');
        $url = route('secure-file.show', ['area' => 'proposal', 'path' => $path]);

        $this->get($url)->assertForbidden();

        $superAdmin = User::role('super_admin')->firstOrFail();
        $this->actingAs($superAdmin)->get($url)->assertOk();
    }

    public function test_seeded_review_logs_match_reviewed_proposals(): void
    {
        Storage::fake('private');
        Storage::fake('public');

        $this->seed(DatabaseSeeder::class);

        $this->assertGreaterThan(0, ReviewLog::query()->count());

        Proposal::query()
            ->where('status', 'Disetujui')
            ->each(fn (Proposal $proposal) => $this->assertDatabaseHas('review_logs', [
                'reviewable_type' => Proposal::class,
                'reviewable_id' => $proposal->id,
                'status_baru' => 'Disetujui',
            ]));

        Proposal::query()
            ->where('status', 'Revisi')
            ->each(fn (Proposal $proposal) => $this->assertDatabaseHas('review_logs', [
                'reviewable_type' => Proposal::class,
                'reviewable_id' => $proposal->id,
                'status_baru' => 'Revisi',
            ]));
    }
}
