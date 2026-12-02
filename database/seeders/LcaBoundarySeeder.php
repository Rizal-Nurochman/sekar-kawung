<?php

namespace Database\Seeders;

use App\Models\Boundary;
use Illuminate\Database\Seeder;

class LcaBoundarySeeder extends Seeder
{
    /**
     * @var array<int, array{id: int, scheme_id: int, description: string, sort_order: int, about_profile: string}>
     */
    private const array BOUNDARIES = [
        [
            'id' => 1,
            'about_profile' => 'gedog',
            'scheme_id' => 1,
            'sort_order' => 1,
            'description' => 'Proses Produksi dari Biji Kapas Sampai Jadi Kain Gedog Tuban',
        ],
        [
            'id' => 2,
            'about_profile' => 'gedog-batik',
            'scheme_id' => 1,
            'sort_order' => 2,
            'description' => 'Proses dari Kain Gedog Tuban sampai Kain Batik Gedog Tuban',
        ],
        [
            'id' => 3,
            'about_profile' => 'pisano',
            'scheme_id' => 2,
            'sort_order' => 1,
            'description' => 'Proses Produksi dari Biji Kapas Sampai Jadi Kain Tenun ATBM Pisano',
        ],
        [
            'id' => 4,
            'about_profile' => 'pisano-batik',
            'scheme_id' => 2,
            'sort_order' => 2,
            'description' => 'Proses dari Kain Tenun ATBM Pisano sampai Kain Batik Tenun ATBM Pisano',
        ],
    ];

    public function run(): void
    {
        Boundary::upsert(
            self::BOUNDARIES,
            uniqueBy: ['id'],
            update: ['scheme_id', 'description', 'sort_order', 'about_profile'],
        );
    }
}
