<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $roles = ['super_admin', 'kemahasiswaan', 'lkpka', 'mpm', 'bem', 'admin_ormawa'];

        foreach ($roles as $role) {
            Role::findOrCreate($role);
        }

        $permissions = [
            'kelola-ormawa',
            'kelola-pengurus',
            'kelola-program-kerja',
            'upload-proposal',
            'upload-rab',
            'upload-lpj',
            'review-proposal',
            'review-rab',
            'review-lpj',
            'export-laporan',
            'kelola-user',
            'kelola-berita',
            'kelola-aspirasi',
            'kelola-kalender',
            'kelola-arsip',
            'kelola-galeri',
            'kelola-website',
            // Tambahan workflow proposal dari patch review, tetap dipertahankan agar panel proposal berfungsi.
            'ajukan-proposal',
            'acc-proposal',
            'reject-proposal',
            'revisi-proposal',
            'lihat-semua-proposal',
            'lihat-proposal-ormawa-sendiri',
        ];

        foreach ($permissions as $permission) {
            Permission::findOrCreate($permission);
        }

        Role::findByName('super_admin')->syncPermissions(Permission::all());

        Role::findByName('kemahasiswaan')->syncPermissions([
            'review-proposal',
            'review-rab',
            'review-lpj',
            'export-laporan',
            'kelola-aspirasi',
            'kelola-arsip',
            // Tambahan workflow proposal.
            'acc-proposal',
            'reject-proposal',
            'revisi-proposal',
            'lihat-semua-proposal',
        ]);

        Role::findByName('lkpka')->syncPermissions(Role::findByName('kemahasiswaan')->permissions);

        Role::findByName('mpm')->syncPermissions([
            'review-proposal',
            'review-rab',
            'review-lpj',
            'kelola-aspirasi',
            'export-laporan',
            // Tambahan workflow proposal.
            'acc-proposal',
            'reject-proposal',
            'revisi-proposal',
            'lihat-semua-proposal',
        ]);

        Role::findByName('bem')->syncPermissions([
            'kelola-berita',
            'kelola-kalender',
            'kelola-galeri',
            'export-laporan',
        ]);

        Role::findByName('admin_ormawa')->syncPermissions([
            'kelola-pengurus',
            'kelola-program-kerja',
            'upload-proposal',
            'upload-rab',
            'upload-lpj',
            // Tambahan workflow proposal.
            'ajukan-proposal',
            'lihat-proposal-ormawa-sendiri',
        ]);

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }
}
