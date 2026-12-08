<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('boundaries', function (Blueprint $table): void {
            if (Schema::hasColumn('boundaries', 'about_profile')) {
                $table->dropColumn('about_profile');
            }
            if (Schema::hasColumn('boundaries', 'about_title')) {
                $table->dropColumn('about_title');
            }
            if (Schema::hasColumn('boundaries', 'about_scope')) {
                $table->dropColumn('about_scope');
            }
        });
    }

    public function down(): void
    {
        Schema::table('boundaries', function (Blueprint $table): void {
            if (! Schema::hasColumn('boundaries', 'about_profile')) {
                $table->string('about_profile')->nullable();
            }
            if (! Schema::hasColumn('boundaries', 'about_title')) {
                $table->string('about_title')->nullable();
            }
            if (! Schema::hasColumn('boundaries', 'about_scope')) {
                $table->string('about_scope')->nullable();
            }
        });
    }
};
