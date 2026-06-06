<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('ormawas', function (Blueprint $table): void {
            if (! Schema::hasColumn('ormawas', 'name')) {
                $table->string('name')->nullable();
            }
            if (! Schema::hasColumn('ormawas', 'type')) {
                $table->string('type')->nullable();
            }
            if (! Schema::hasColumn('ormawas', 'short_description')) {
                $table->text('short_description')->nullable();
            }
            if (! Schema::hasColumn('ormawas', 'description')) {
                $table->longText('description')->nullable();
            }
            if (! Schema::hasColumn('ormawas', 'vision')) {
                $table->longText('vision')->nullable();
            }
            if (! Schema::hasColumn('ormawas', 'mission')) {
                $table->longText('mission')->nullable();
            }
            if (! Schema::hasColumn('ormawas', 'objectives')) {
                $table->longText('objectives')->nullable();
            }
            if (! Schema::hasColumn('ormawas', 'banner')) {
                $table->string('banner')->nullable();
            }
            if (! Schema::hasColumn('ormawas', 'address')) {
                $table->text('address')->nullable();
            }
            if (! Schema::hasColumn('ormawas', 'phone')) {
                $table->string('phone')->nullable();
            }
            if (! Schema::hasColumn('ormawas', 'website')) {
                $table->string('website')->nullable();
            }
            if (! Schema::hasColumn('ormawas', 'is_active')) {
                $table->boolean('is_active')->default(true);
            }
        });

        DB::table('ormawas')->orderBy('id')->each(function (object $ormawa): void {
            DB::table('ormawas')->where('id', $ormawa->id)->update([
                'name' => $ormawa->name ?: $ormawa->nama,
                'type' => $ormawa->type ?: $ormawa->jenis_ormawa,
                'short_description' => $ormawa->short_description ?: $ormawa->deskripsi,
                'description' => $ormawa->description ?: $ormawa->deskripsi,
                'vision' => $ormawa->vision ?: $ormawa->visi,
                'mission' => $ormawa->mission ?: $ormawa->misi,
                'phone' => $ormawa->phone ?: $ormawa->kontak,
                'is_active' => (bool) $ormawa->status,
            ]);
        });

        if (! Schema::hasTable('ormawa_divisions')) {
            Schema::create('ormawa_divisions', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('ormawa_id')->constrained('ormawas')->cascadeOnDelete();
                $table->string('name');
                $table->string('slug');
                $table->string('type')->nullable();
                $table->text('description')->nullable();
                $table->longText('main_tasks')->nullable();
                $table->longText('featured_programs')->nullable();
                $table->unsignedInteger('sort_order')->default(0);
                $table->boolean('is_active')->default(true);
                $table->timestamps();

                $table->unique(['ormawa_id', 'slug']);
            });
        }

        if (! Schema::hasTable('ormawa_members')) {
            Schema::create('ormawa_members', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('ormawa_id')->constrained('ormawas')->cascadeOnDelete();
                $table->foreignId('division_id')->nullable()->constrained('ormawa_divisions')->nullOnDelete();
                $table->string('name');
                $table->string('nim')->nullable();
                $table->string('position');
                $table->string('period')->nullable();
                $table->string('photo')->nullable();
                $table->text('bio')->nullable();
                $table->string('instagram')->nullable();
                $table->string('email')->nullable();
                $table->string('phone')->nullable();
                $table->unsignedInteger('sort_order')->default(0);
                $table->boolean('is_active')->default(true);
                $table->timestamps();

                $table->unique(['ormawa_id', 'nim']);
            });
        }

        if (! Schema::hasTable('ormawa_programs')) {
            Schema::create('ormawa_programs', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('ormawa_id')->constrained('ormawas')->cascadeOnDelete();
                $table->foreignId('division_id')->nullable()->constrained('ormawa_divisions')->nullOnDelete();
                $table->string('name');
                $table->string('slug');
                $table->text('description');
                $table->enum('category', ['unggulan', 'rutin', 'insidental', 'kolaborasi']);
                $table->string('period')->nullable();
                $table->enum('status', ['planned', 'ongoing', 'completed', 'cancelled'])->default('planned');
                $table->date('start_date')->nullable();
                $table->date('end_date')->nullable();
                $table->string('cover_image')->nullable();
                $table->boolean('is_featured')->default(false);
                $table->timestamps();

                $table->unique(['ormawa_id', 'slug']);
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('ormawa_programs');
        Schema::dropIfExists('ormawa_members');
        Schema::dropIfExists('ormawa_divisions');

        Schema::table('ormawas', function (Blueprint $table): void {
            $columns = [
                'name',
                'type',
                'short_description',
                'description',
                'vision',
                'mission',
                'objectives',
                'banner',
                'address',
                'phone',
                'website',
                'is_active',
            ];

            foreach ($columns as $column) {
                if (Schema::hasColumn('ormawas', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
