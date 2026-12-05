<?php

namespace Database\Seeders;

use App\Models\Activity;
use Illuminate\Database\Seeder;

class LcaActivitySeeder extends Seeder
{
    /**
     * @var array<int, array{id: int, process_id: int, sort_order: int, activity_unit_id: int|null, emission_factor_id: int|null, description: string, input_type: string}>
     */
    private const array ACTIVITIES = [
        ['id' => 1, 'process_id' => 1, 'sort_order' => 1, 'activity_unit_id' => null, 'emission_factor_id' => null, 'description' => 'Cangkul', 'input_type' => 'boolean'],
        ['id' => 2, 'process_id' => 1, 'sort_order' => 2, 'activity_unit_id' => 11, 'emission_factor_id' => 1, 'description' => 'Pupuk Organik Mandiri', 'input_type' => 'quantity'],
        ['id' => 3, 'process_id' => 2, 'sort_order' => 1, 'activity_unit_id' => null, 'emission_factor_id' => null, 'description' => 'Pengairan Tadah Hujan/Rain Feed', 'input_type' => 'boolean'],
        ['id' => 4, 'process_id' => 2, 'sort_order' => 2, 'activity_unit_id' => 2, 'emission_factor_id' => 2, 'description' => 'Pengairan Artificial (Pompa Diesel)', 'input_type' => 'quantity'],
        ['id' => 5, 'process_id' => 2, 'sort_order' => 3, 'activity_unit_id' => 6, 'emission_factor_id' => 3, 'description' => 'Pengairan Artificial (Pompa Listrik)', 'input_type' => 'quantity'],
        ['id' => 6, 'process_id' => 2, 'sort_order' => 4, 'activity_unit_id' => 11, 'emission_factor_id' => 1, 'description' => 'Pupuk Organic Mandiri', 'input_type' => 'quantity'],
        ['id' => 7, 'process_id' => 2, 'sort_order' => 5, 'activity_unit_id' => 12, 'emission_factor_id' => 4, 'description' => 'Pestisida Organic Mandiri', 'input_type' => 'quantity'],
        ['id' => 8, 'process_id' => 3, 'sort_order' => 1, 'activity_unit_id' => null, 'emission_factor_id' => null, 'description' => 'Hand-picked', 'input_type' => 'boolean'],
        ['id' => 9, 'process_id' => 3, 'sort_order' => 2, 'activity_unit_id' => null, 'emission_factor_id' => null, 'description' => 'Sun-dried', 'input_type' => 'boolean'],
        ['id' => 10, 'process_id' => 3, 'sort_order' => 3, 'activity_unit_id' => null, 'emission_factor_id' => null, 'description' => 'Stored Naturally/No Electric Humidity Control', 'input_type' => 'boolean'],
        ['id' => 11, 'process_id' => 4, 'sort_order' => 1, 'activity_unit_id' => null, 'emission_factor_id' => null, 'description' => 'Hand-ginning', 'input_type' => 'boolean'],
        ['id' => 12, 'process_id' => 4, 'sort_order' => 2, 'activity_unit_id' => null, 'emission_factor_id' => null, 'description' => 'Hand-carding', 'input_type' => 'boolean'],
        ['id' => 13, 'process_id' => 5, 'sort_order' => 1, 'activity_unit_id' => null, 'emission_factor_id' => null, 'description' => 'Hand-spinning', 'input_type' => 'boolean'],
        ['id' => 14, 'process_id' => 5, 'sort_order' => 2, 'activity_unit_id' => null, 'emission_factor_id' => null, 'description' => 'Hand-weaving', 'input_type' => 'boolean'],
        ['id' => 15, 'process_id' => 6, 'sort_order' => 1, 'activity_unit_id' => 13, 'emission_factor_id' => 5, 'description' => 'Input Malam (Dibeli)', 'input_type' => 'quantity'],
        ['id' => 16, 'process_id' => 6, 'sort_order' => 2, 'activity_unit_id' => 6, 'emission_factor_id' => 6, 'description' => 'Input Lampu Penerangan', 'input_type' => 'quantity'],
        ['id' => 17, 'process_id' => 6, 'sort_order' => 3, 'activity_unit_id' => 14, 'emission_factor_id' => 7, 'description' => 'Input Gas untuk Kompor', 'input_type' => 'quantity'],
        ['id' => 18, 'process_id' => 7, 'sort_order' => 1, 'activity_unit_id' => null, 'emission_factor_id' => null, 'description' => 'Transport ke Kota untuk Proses Pewarnaan Batik (Jika ada)', 'input_type' => 'quantity'],
        ['id' => 19, 'process_id' => 7, 'sort_order' => 2, 'activity_unit_id' => 14, 'emission_factor_id' => 8, 'description' => 'Gas untuk Perebusan', 'input_type' => 'quantity'],
        ['id' => 20, 'process_id' => 7, 'sort_order' => 3, 'activity_unit_id' => 14, 'emission_factor_id' => 7, 'description' => 'Pasta untuk Pewarnaan (Strobilanthes cussia)', 'input_type' => 'quantity'],
        ['id' => 21, 'process_id' => 7, 'sort_order' => 4, 'activity_unit_id' => null, 'emission_factor_id' => null, 'description' => 'Jemur Matahari', 'input_type' => 'boolean'],
        ['id' => 22, 'process_id' => 8, 'sort_order' => 1, 'activity_unit_id' => null, 'emission_factor_id' => null, 'description' => 'Limbah Gergaji, Daun/Kulit Kayu/Akar/Bunga', 'input_type' => 'boolean'],
        ['id' => 23, 'process_id' => 8, 'sort_order' => 2, 'activity_unit_id' => 15, 'emission_factor_id' => 13, 'description' => 'Kayu Bakar', 'input_type' => 'quantity'],
        ['id' => 24, 'process_id' => 8, 'sort_order' => 3, 'activity_unit_id' => null, 'emission_factor_id' => null, 'description' => 'Jemur Matahari', 'input_type' => 'boolean'],
        ['id' => 25, 'process_id' => 9, 'sort_order' => 1, 'activity_unit_id' => null, 'emission_factor_id' => null, 'description' => 'Transport ke Kota untuk Proses Pewarnaan Batik (Jika ada)', 'input_type' => 'quantity'],
        ['id' => 26, 'process_id' => 9, 'sort_order' => 2, 'activity_unit_id' => null, 'emission_factor_id' => null, 'description' => 'Daun/Kulit Kayu/Akar/Bunga', 'input_type' => 'boolean'],
        ['id' => 27, 'process_id' => 9, 'sort_order' => 3, 'activity_unit_id' => 15, 'emission_factor_id' => 13, 'description' => 'Kayu Bakar', 'input_type' => 'quantity'],
        ['id' => 28, 'process_id' => 9, 'sort_order' => 4, 'activity_unit_id' => null, 'emission_factor_id' => null, 'description' => 'Jemur Matahari', 'input_type' => 'boolean'],
        ['id' => 29, 'process_id' => 10, 'sort_order' => 1, 'activity_unit_id' => null, 'emission_factor_id' => null, 'description' => 'Cangkul', 'input_type' => 'boolean'],
        ['id' => 30, 'process_id' => 10, 'sort_order' => 2, 'activity_unit_id' => 11, 'emission_factor_id' => 1, 'description' => 'Pupuk Organic Mandiri', 'input_type' => 'quantity'],
        ['id' => 31, 'process_id' => 11, 'sort_order' => 1, 'activity_unit_id' => null, 'emission_factor_id' => null, 'description' => 'Pengairan Tadah Hujan/Rain Feed', 'input_type' => 'boolean'],
        ['id' => 32, 'process_id' => 11, 'sort_order' => 2, 'activity_unit_id' => 2, 'emission_factor_id' => 2, 'description' => 'Pengairan Artificial (Pompa Diesel)', 'input_type' => 'quantity'],
        ['id' => 33, 'process_id' => 11, 'sort_order' => 3, 'activity_unit_id' => 6, 'emission_factor_id' => 3, 'description' => 'Pengairan Artificial (Pompa Listrik)', 'input_type' => 'quantity'],
        ['id' => 34, 'process_id' => 11, 'sort_order' => 4, 'activity_unit_id' => 11, 'emission_factor_id' => 1, 'description' => 'Pupuk Organik Mandiri', 'input_type' => 'quantity'],
        ['id' => 35, 'process_id' => 11, 'sort_order' => 5, 'activity_unit_id' => 12, 'emission_factor_id' => 4, 'description' => 'Pestisida Organik Mandiri', 'input_type' => 'quantity'],
        ['id' => 36, 'process_id' => 12, 'sort_order' => 1, 'activity_unit_id' => null, 'emission_factor_id' => null, 'description' => 'Hand-picked', 'input_type' => 'boolean'],
        ['id' => 37, 'process_id' => 12, 'sort_order' => 2, 'activity_unit_id' => null, 'emission_factor_id' => null, 'description' => 'Sun-dried', 'input_type' => 'boolean'],
        ['id' => 38, 'process_id' => 12, 'sort_order' => 3, 'activity_unit_id' => null, 'emission_factor_id' => null, 'description' => 'Stored Naturally/No Electric Humidity Control', 'input_type' => 'boolean'],
        ['id' => 39, 'process_id' => 13, 'sort_order' => 1, 'activity_unit_id' => null, 'emission_factor_id' => null, 'description' => 'Transport ke Kota Lain Pasca Panen (Jika ada)', 'input_type' => 'quantity'],
        ['id' => 40, 'process_id' => 13, 'sort_order' => 2, 'activity_unit_id' => null, 'emission_factor_id' => null, 'description' => 'Bensin untuk Mesin Ginning', 'input_type' => 'quantity'],
        ['id' => 41, 'process_id' => 13, 'sort_order' => 3, 'activity_unit_id' => null, 'emission_factor_id' => null, 'description' => 'Transport ke Kota Lain untuk Proses Lanjut (Jika ada)', 'input_type' => 'quantity'],
        ['id' => 42, 'process_id' => 13, 'sort_order' => 4, 'activity_unit_id' => 6, 'emission_factor_id' => 6, 'description' => 'Listrik untuk Mesin Carding', 'input_type' => 'quantity'],
        ['id' => 43, 'process_id' => 14, 'sort_order' => 1, 'activity_unit_id' => null, 'emission_factor_id' => null, 'description' => 'Pengiriman Sliver ke Kota Lain untuk Proses Lanjut (Jika ada)', 'input_type' => 'quantity'],
        ['id' => 44, 'process_id' => 14, 'sort_order' => 2, 'activity_unit_id' => null, 'emission_factor_id' => null, 'description' => 'Spinning dengan Mesin Pabrik', 'input_type' => 'quantity'],
        ['id' => 45, 'process_id' => 14, 'sort_order' => 3, 'activity_unit_id' => null, 'emission_factor_id' => null, 'description' => 'Transport ke Kota Lain untuk Proses Lanjut (Jika ada)', 'input_type' => 'quantity'],
        ['id' => 46, 'process_id' => 14, 'sort_order' => 4, 'activity_unit_id' => null, 'emission_factor_id' => null, 'description' => 'Tenun Tangan ATBM', 'input_type' => 'boolean'],
        ['id' => 47, 'process_id' => 14, 'sort_order' => 5, 'activity_unit_id' => null, 'emission_factor_id' => null, 'description' => 'Transport Kembali (Jika ada)', 'input_type' => 'quantity'],
        ['id' => 48, 'process_id' => 15, 'sort_order' => 1, 'activity_unit_id' => null, 'emission_factor_id' => null, 'description' => 'Transport ke Kota untuk Proses Pewarnaan Batik (Jika ada)', 'input_type' => 'quantity'],
        ['id' => 49, 'process_id' => 15, 'sort_order' => 2, 'activity_unit_id' => 13, 'emission_factor_id' => 5, 'description' => 'Input Malam (Dibeli)', 'input_type' => 'quantity'],
        ['id' => 50, 'process_id' => 15, 'sort_order' => 3, 'activity_unit_id' => 6, 'emission_factor_id' => 3, 'description' => 'Input Lampu Penerangan', 'input_type' => 'quantity'],
        ['id' => 51, 'process_id' => 15, 'sort_order' => 4, 'activity_unit_id' => 14, 'emission_factor_id' => 7, 'description' => 'Input Gas untuk Kompor', 'input_type' => 'quantity'],
        ['id' => 52, 'process_id' => 16, 'sort_order' => 1, 'activity_unit_id' => null, 'emission_factor_id' => null, 'description' => 'Transport ke Kota untuk Proses Pewarnaan Batik (Jika ada)', 'input_type' => 'quantity'],
        ['id' => 53, 'process_id' => 16, 'sort_order' => 2, 'activity_unit_id' => 14, 'emission_factor_id' => 7, 'description' => 'Gas untuk Perebusan', 'input_type' => 'quantity'],
        ['id' => 54, 'process_id' => 16, 'sort_order' => 3, 'activity_unit_id' => 14, 'emission_factor_id' => 7, 'description' => 'Pasta untuk Pewarnaan (Strobilanthes cussia)', 'input_type' => 'quantity'],
        ['id' => 55, 'process_id' => 16, 'sort_order' => 4, 'activity_unit_id' => null, 'emission_factor_id' => null, 'description' => 'Jemur Matahari', 'input_type' => 'boolean'],
        ['id' => 56, 'process_id' => 17, 'sort_order' => 1, 'activity_unit_id' => null, 'emission_factor_id' => null, 'description' => 'Transport ke Kota untuk Proses Pewarnaan Batik (Jika ada)', 'input_type' => 'quantity'],
        ['id' => 57, 'process_id' => 17, 'sort_order' => 2, 'activity_unit_id' => null, 'emission_factor_id' => null, 'description' => 'Daun/Kulit Kayu/Akar/Bunga', 'input_type' => 'boolean'],
        ['id' => 58, 'process_id' => 17, 'sort_order' => 3, 'activity_unit_id' => 15, 'emission_factor_id' => 16, 'description' => 'Kayu Bakar', 'input_type' => 'quantity'],
        ['id' => 59, 'process_id' => 17, 'sort_order' => 4, 'activity_unit_id' => null, 'emission_factor_id' => null, 'description' => 'Jemur Matahari', 'input_type' => 'boolean'],
    ];

    public function run(): void
    {
        Activity::upsert(
            self::ACTIVITIES,
            uniqueBy: ['id'],
            update: ['process_id', 'activity_unit_id', 'emission_factor_id', 'sort_order', 'description', 'input_type'],
        );
    }
}
