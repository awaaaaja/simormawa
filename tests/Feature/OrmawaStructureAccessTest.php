<?php

namespace Tests\Feature;

use App\Filament\Resources\OrmawaMemberResource;
use App\Models\Ormawa;
use App\Models\OrmawaDivision;
use App\Models\OrmawaMember;
use App\Models\User;
use Database\Seeders\OrmawaSeedeer;
use Database\Seeders\OrmawaStructureSeeder;
use Database\Seeders\RolePermissionSeeder;
use Database\Seeders\UserSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class OrmawaStructureAccessTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed([
            RolePermissionSeeder::class,
            UserSeeder::class,
            OrmawaSeedeer::class,
            OrmawaStructureSeeder::class,
        ]);
    }

    public function test_admin_ormawa_can_only_update_own_structure_and_cannot_delete_members(): void
    {
        $himaAdmin = User::where('email', 'hima@simormawa.test')->firstOrFail();
        $himaMember = OrmawaMember::where('ormawa_id', $himaAdmin->ormawa_id)->firstOrFail();
        $bemMember = OrmawaMember::whereHas('ormawa', fn ($query) => $query->where('nama', 'BEM Universitas Adzkia'))->firstOrFail();

        $this->assertTrue(Gate::forUser($himaAdmin)->allows('update', $himaMember));
        $this->assertFalse(Gate::forUser($himaAdmin)->allows('update', $bemMember));
        $this->assertFalse(Gate::forUser($himaAdmin)->allows('delete', $himaMember));
    }

    public function test_reviewer_accounts_are_read_only_and_super_admin_can_manage_all(): void
    {
        $member = OrmawaMember::firstOrFail();
        $mpm = User::where('email', 'mpm@simormawa.test')->firstOrFail();
        $bem = User::where('email', 'bem@simormawa.test')->firstOrFail();
        $superAdmin = User::where('email', 'admin@simormawa.test')->firstOrFail();

        $this->assertTrue(Gate::forUser($mpm)->allows('view', $member));
        $this->assertFalse(Gate::forUser($mpm)->allows('update', $member));
        $this->assertFalse(Gate::forUser($bem)->allows('update', $member));
        $this->assertTrue(Gate::forUser($superAdmin)->allows('delete', $member));
    }

    public function test_resource_queries_lock_each_admin_ormawa_to_its_own_organization(): void
    {
        foreach ([
            'hima@simormawa.test',
            'ukm@simormawa.test',
            'admin_bem_ormawa@simormawa.test',
            'admin_mpm_ormawa@simormawa.test',
        ] as $email) {
            $user = User::where('email', $email)->firstOrFail();
            $this->actingAs($user);

            $ormawaIds = OrmawaMemberResource::getEloquentQuery()
                ->pluck('ormawa_id')
                ->unique()
                ->values()
                ->all();

            $this->assertSame([$user->ormawa_id], $ormawaIds);
            $this->assertTrue(OrmawaMemberResource::canCreate());
            $this->assertFalse(OrmawaMemberResource::canDeleteAny());
        }

        foreach (['mpm@simormawa.test', 'bem@simormawa.test'] as $email) {
            $this->actingAs(User::where('email', $email)->firstOrFail());

            $this->assertGreaterThan(1, OrmawaMemberResource::getEloquentQuery()->distinct()->count('ormawa_id'));
            $this->assertFalse(OrmawaMemberResource::canCreate());
        }
    }

    public function test_member_rejects_a_division_from_another_ormawa(): void
    {
        $hima = Ormawa::where('nama', 'HIMA Informatika')->firstOrFail();
        $bemDivision = OrmawaDivision::whereHas('ormawa', fn ($query) => $query->where('nama', 'BEM Universitas Adzkia'))->firstOrFail();

        $this->expectException(ValidationException::class);

        OrmawaMember::create([
            'ormawa_id' => $hima->id,
            'division_id' => $bemDivision->id,
            'name' => 'Data Tidak Valid',
            'position' => 'Anggota',
        ]);
    }

    public function test_public_ormawa_pages_display_the_upgraded_structure(): void
    {
        $hima = Ormawa::where('nama', 'HIMA Informatika')->firstOrFail();

        $this->get(route('ormawa'))->assertOk()->assertSee('HIMA Informatika');
        $this->get(route('ormawa.detail', $hima->slug))
            ->assertOk()
            ->assertSee('Divisi Akademik dan Teknologi')
            ->assertSee('Tech Learning Series');
    }
}
