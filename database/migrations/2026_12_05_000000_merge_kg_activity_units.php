<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    private const array LEGACY_KG_UNIT_IDS = [11, 12, 13, 14, 15];

    private const array LEGACY_KG_UNITS = [
        ['id' => 11, 'unit_name' => 'kg pupuk agregat'],
        ['id' => 12, 'unit_name' => 'kg pestisida organik'],
        ['id' => 13, 'unit_name' => 'kg malam (paraffin wax)'],
        ['id' => 14, 'unit_name' => 'kg LPG'],
        ['id' => 15, 'unit_name' => 'kg kayu bakar'],
    ];

    public function up(): void
    {
        DB::table('activities')
            ->whereIn('activity_unit_id', self::LEGACY_KG_UNIT_IDS)
            ->update(['activity_unit_id' => 1]);

        if (DB::getSchemaBuilder()->hasTable('options')) {
            DB::table('options')
                ->whereIn('activity_unit_id', self::LEGACY_KG_UNIT_IDS)
                ->update(['activity_unit_id' => 1]);
        }

        DB::table('activity_units')
            ->whereIn('id', self::LEGACY_KG_UNIT_IDS)
            ->delete();
    }

    public function down(): void
    {
        DB::table('activity_units')->upsert(
            array_map(fn (array $u): array => [
                'id' => $u['id'],
                'unit_name' => $u['unit_name'],
                'created_at' => now(),
                'updated_at' => now(),
            ], self::LEGACY_KG_UNITS),
            uniqueBy: ['id'],
            update: ['unit_name'],
        );
    }
};
