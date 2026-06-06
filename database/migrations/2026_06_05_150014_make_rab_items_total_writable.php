<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement('ALTER TABLE rab_items MODIFY total DECIMAL(15, 2) NULL');
    }

    public function down(): void
    {
        DB::statement('ALTER TABLE rab_items MODIFY total DECIMAL(15, 2) GENERATED ALWAYS AS (jumlah * harga_satuan) STORED');
    }
};
