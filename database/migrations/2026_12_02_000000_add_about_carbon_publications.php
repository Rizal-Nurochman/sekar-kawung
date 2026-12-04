<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('boundaries', function (Blueprint $table): void {
            $table->string('about_profile')->nullable();
            $table->string('about_title')->nullable();
            $table->string('about_scope')->nullable();
            $table->text('about_summary')->nullable();
        });

        foreach ([
            'Proses Produksi dari Biji Kapas Sampai Jadi Kain Gedog Tuban' => 'gedog',
            'Proses dari Kain Gedog Tuban sampai Kain Batik Gedog Tuban' => 'gedog-batik',
            'Proses Produksi dari Biji Kapas Sampai Jadi Kain Tenun ATBM Pisano' => 'pisano',
            'Proses dari Kain Tenun ATBM Pisano sampai Kain Batik Tenun ATBM Pisano' => 'pisano-batik',
        ] as $description => $profile) {
            DB::table('boundaries')->where('description', $description)->update(['about_profile' => $profile]);
        }

        Schema::table('sustainability_report_items', function (Blueprint $table): void {
            $table->foreignId('boundary_id')->nullable()->constrained()->nullOnDelete();
            $table->boolean('emission_quantified')->nullable();
        });

        // Legacy reports can recover their current boundary, but not their original factor coverage.
        DB::table('sustainability_report_items')->update([
            'boundary_id' => DB::raw('(SELECT processes.boundary_id FROM activities
                INNER JOIN processes ON processes.id = activities.process_id
                WHERE activities.id = sustainability_report_items.activity_id)'),
        ]);

        Schema::create('about_carbon_publications', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('boundary_id')->unique()->constrained()->cascadeOnDelete();
            $table->foreignId('sustainability_report_id')->constrained()->cascadeOnDelete();
            $table->decimal('emission', total: 20, places: 10);
            $table->string('basis');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('about_carbon_publications');

        Schema::table('sustainability_report_items', function (Blueprint $table): void {
            $table->dropConstrainedForeignId('boundary_id');
            $table->dropColumn('emission_quantified');
        });

        Schema::table('boundaries', function (Blueprint $table): void {
            $table->dropColumn(['about_profile', 'about_title', 'about_scope', 'about_summary']);
        });
    }
};
