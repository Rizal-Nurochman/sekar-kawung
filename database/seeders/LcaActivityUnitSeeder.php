<?php

namespace Database\Seeders;

use App\Models\ActivityUnit;
use Illuminate\Database\Seeder;

class LcaActivityUnitSeeder extends Seeder
{
    /**
     * @var array<int, array{id: int, unit_name: string}>
     */
    private const array ACTIVITY_UNITS = [
        ['id' => 1, 'unit_name' => 'kg'],
        ['id' => 2, 'unit_name' => 'Liter solar/diesel'],
        ['id' => 6, 'unit_name' => 'kWh'],
        ['id' => 8, 'unit_name' => 'km'],
        ['id' => 10, 'unit_name' => 'Liter bensin'],
        ['id' => 11, 'unit_name' => 'kg pupuk agregat'],
        ['id' => 12, 'unit_name' => 'kg pestisida organik'],
        ['id' => 13, 'unit_name' => 'kg malam (paraffin wax)'],
        ['id' => 14, 'unit_name' => 'kg LPG'],
        ['id' => 15, 'unit_name' => 'kg kayu bakar'],
    ];

    public function run(): void
    {
        ActivityUnit::upsert(
            self::ACTIVITY_UNITS,
            uniqueBy: ['id'],
            update: ['unit_name'],
        );
    }
}
