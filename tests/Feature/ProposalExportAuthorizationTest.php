<?php

namespace Tests\Feature;

use App\Exports\ProposalExport;
use App\Models\Ormawa;
use App\Models\ProgramKerja;
use App\Models\Proposal;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class ProposalExportAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_filament_login_instead_of_receiving_server_error(): void
    {
        $this->get(route('export.proposal.pdf'))
            ->assertRedirect(route('filament.admin.auth.login'));
    }

    public function test_super_admin_can_export_all_proposals(): void
    {
        [$hima, $ukm] = $this->createProposalFixtures();
        $user = $this->userWithRole('super_admin');

        $this->assertSame(2, (new ProposalExport($user))->query()->count());
        $this->actingAs($user)->get(route('export.proposal.pdf'))->assertOk();
    }

    public function test_bem_cannot_export_proposals(): void
    {
        $this->createProposalFixtures();
        $user = $this->userWithRole('bem');

        $this->assertSame(0, (new ProposalExport($user))->query()->count());
        $this->actingAs($user)->get(route('export.proposal.pdf'))->assertForbidden();
    }

    public function test_admin_ormawa_export_is_scoped_to_own_ormawa(): void
    {
        [$hima, $ukm] = $this->createProposalFixtures();
        $user = $this->userWithRole('admin_ormawa', $hima);
        $query = (new ProposalExport($user))->query();

        $this->assertSame(1, $query->count());
        $this->assertTrue($query->get()->every(
            fn (Proposal $proposal): bool => (int) $proposal->ormawa_id === (int) $hima->id,
        ));
        $this->assertFalse($query->get()->contains('ormawa_id', $ukm->id));
        $this->actingAs($user)->get(route('export.proposal.pdf'))->assertOk();
    }

    /**
     * @return array{Ormawa, Ormawa}
     */
    private function createProposalFixtures(): array
    {
        $hima = Ormawa::create([
            'nama' => 'HIMA Informatika',
            'slug' => 'hima-informatika',
            'jenis_ormawa' => 'HIMA/HMPS',
            'status' => true,
        ]);
        $ukm = Ormawa::create([
            'nama' => 'UKM Seni',
            'slug' => 'ukm-seni',
            'jenis_ormawa' => 'UKM',
            'status' => true,
        ]);

        foreach ([$hima, $ukm] as $index => $ormawa) {
            $program = ProgramKerja::create([
                'ormawa_id' => $ormawa->id,
                'nama_program' => 'Program ' . $ormawa->nama,
                'status' => 'Draft',
            ]);

            Proposal::create([
                'program_kerja_id' => $program->id,
                'ormawa_id' => $ormawa->id,
                'nomor_pengajuan' => 'PROP-TEST-' . ($index + 1),
                'judul' => 'Proposal ' . $ormawa->nama,
                'dana_diajukan' => 1000000,
                'status' => 'Draft',
            ]);
        }

        return [$hima, $ukm];
    }

    private function userWithRole(string $role, ?Ormawa $ormawa = null): User
    {
        Role::findOrCreate($role);

        $user = User::factory()->create([
            'ormawa_id' => $ormawa?->id,
            'status' => true,
        ]);
        $user->assignRole($role);

        return $user;
    }
}
