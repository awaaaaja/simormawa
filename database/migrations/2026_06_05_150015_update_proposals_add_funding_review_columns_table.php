<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('proposals', function (Blueprint $table) {
            if (! Schema::hasColumn('proposals', 'dana_diajukan')) {
                $table->decimal('dana_diajukan', 15, 2)->nullable()->after('judul');
            }

            if (! Schema::hasColumn('proposals', 'dana_disetujui')) {
                $table->decimal('dana_disetujui', 15, 2)->nullable()->after('dana_diajukan');
            }

            if (! Schema::hasColumn('proposals', 'tanggal_kegiatan')) {
                $table->date('tanggal_kegiatan')->nullable()->after('dana_disetujui');
            }

            if (! Schema::hasColumn('proposals', 'tujuan_kegiatan')) {
                $table->text('tujuan_kegiatan')->nullable()->after('tanggal_kegiatan');
            }

            if (! Schema::hasColumn('proposals', 'alasan_pengajuan_dana')) {
                $table->text('alasan_pengajuan_dana')->nullable()->after('tujuan_kegiatan');
            }

            if (! Schema::hasColumn('proposals', 'revisi_ke')) {
                $table->unsignedInteger('revisi_ke')->default(0)->after('catatan_reviewer');
            }

            if (! Schema::hasColumn('proposals', 'reviewed_by_role')) {
                $table->string('reviewed_by_role')->nullable()->after('reviewed_by');
            }

            if (! Schema::hasColumn('proposals', 'approved_at')) {
                $table->timestamp('approved_at')->nullable()->after('reviewed_by_role');
            }

            if (! Schema::hasColumn('proposals', 'rejected_at')) {
                $table->timestamp('rejected_at')->nullable()->after('approved_at');
            }

            if (! Schema::hasColumn('proposals', 'revision_requested_at')) {
                $table->timestamp('revision_requested_at')->nullable()->after('rejected_at');
            }
        });
    }

    public function down(): void
    {
        Schema::table('proposals', function (Blueprint $table) {
            foreach ([
                'revision_requested_at',
                'rejected_at',
                'approved_at',
                'reviewed_by_role',
                'revisi_ke',
                'alasan_pengajuan_dana',
                'tujuan_kegiatan',
                'tanggal_kegiatan',
                'dana_disetujui',
                'dana_diajukan',
            ] as $column) {
                if (Schema::hasColumn('proposals', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
