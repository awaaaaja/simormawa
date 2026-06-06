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
            OrmawaStructureSeeder::class,
            PengurusSeeder::class,
            ProgramKerjaSeeder::class,
            ProposalRabLpjSeeder::class,
            ProposalReviewLogSeeder::class,
            AspirasiSeeder::class,
            BeritaSeeder::class,
            KalenderSeeder::class,
            DokumenSeeder::class,
            DemoFileSeeder::class,
        ]);
    }
}
