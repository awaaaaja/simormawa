<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            RolePermissionSeeder::class,
            UserSeeder::class,
            OrmawaSeedeer::class,
            PengurusSeeder::class,
            ProgramKerjaSeeder::class,
            ProposalRabLpjSeeder::class,
            AspirasiSeeder::class,
            BeritaSeeder::class,
            KalenderSeeder::class,
            DokumenSeeder::class,
        ]);
    }
}
