<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            ['name' => 'Super Admin', 'email' => 'superadmin@simormawa.test', 'role' => 'super_admin'],
            ['name' => 'Super Admin Utama', 'email' => 'admin@simormawa.test', 'role' => 'super_admin'],
            ['name' => 'Admin Kemahasiswaan', 'email' => 'kemahasiswaan@simormawa.test', 'role' => 'kemahasiswaan'],
            ['name' => 'Admin LKPKA', 'email' => 'lkpka@simormawa.test', 'role' => 'lkpka'],
            ['name' => 'Admin MPM', 'email' => 'mpm@simormawa.test', 'role' => 'mpm'],
            ['name' => 'Admin BEM', 'email' => 'bem@simormawa.test', 'role' => 'bem'],
            ['name' => 'Admin HIMA Informatika', 'email' => 'hima@simormawa.test', 'role' => 'admin_ormawa'],
            ['name' => 'Admin UKM Seni', 'email' => 'ukm@simormawa.test', 'role' => 'admin_ormawa'],
            ['name' => 'Admin Struktur BEM', 'email' => 'admin_bem_ormawa@simormawa.test', 'role' => 'admin_ormawa'],
            ['name' => 'Admin Struktur MPM', 'email' => 'admin_mpm_ormawa@simormawa.test', 'role' => 'admin_ormawa'],
        ];

        foreach ($users as $data) {
            $user = User::updateOrCreate(
                ['email' => $data['email']],
                [
                    'name' => $data['name'],
                    'password' => bcrypt('password'),
                    'status' => true,
                ],
            );

            $user->syncRoles([$data['role']]);
        }
    }
}
