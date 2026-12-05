<?php

namespace Database\Seeders;

use App\Models\Source;
use Illuminate\Database\Seeder;

class LcaSourceSeeder extends Seeder
{
    /**
     * @var array<int, array{id: int, title: string, link_reference: string|null}>
     */
    private const array SOURCES = [
        [
            'id' => 1,
            'title' => 'IPCC 2019, Ucaroglu (2024) & Hillabs (2026)',
            'link_reference' => "https://www.ipcc-nggip.iges.or.jp/?secure_file=2770&_wpnonce=a1f4904a8e#page=13\nhttps://link.springer.com/article/10.1007/s11270-024-07142-0\nhttps://umaine.edu/soiltestinglab/wp-content/uploads/sites/227/2016/07/Compost-Report-Interpretation-Guide.pdf",
        ],
        [
            'id' => 2,
            'title' => 'WRI Indonesia (2021)',
            'link_reference' => 'https://wri-indonesia.org/sites/default/files/Indonesia%20Zero%20Emissions%20Application%20%28EMISI%29-%20Methodology%20for%20Calculating%20Individual%20Emissions%20from%20Goods%20Deliveries%2C%20and%20Marine%20and%20Aviation%20Transport%20v5.pdf',
        ],
        [
            'id' => 3,
            'title' => 'Keputusan Menteri Energi dan Sumber Daya Mineral Republik Indonesia Nomor 163.K/HK.02/MEM.S/2021',
            'link_reference' => 'https://jdih.esdm.go.id/common/dokumen-external/Kepmen%20ESDM%20No.%20163.K_HK.02-MEM.S-2021.pdf',
        ],
        [
            'id' => 4,
            'title' => 'life waste 4 green',
            'link_reference' => 'https://waste4green.eu/en/monitoring-impact-actions',
        ],
        [
            'id' => 5,
            'title' => 'INVENTARISASI GAS RUMAH KACA KOTA SURAKARTA & UNFCC',
            'link_reference' => 'Laporan Akhir IGRK 2024.pdf dan https://unfccc.int/sites/default/files/resource/FI_NID_UN_2022_2024-12-16.pdf',
        ],
        [
            'id' => 6,
            'title' => 'Keputusan Menteri Energi dan Sumber Daya Mineral Republik Indonesia Nomor 163.K/HK.02/MEM.S/2021',
            'link_reference' => 'https://jdih.esdm.go.id/common/dokumen-external/Kepmen%20ESDM%20No.%20163.K_HK.02-MEM.S-2021.pdf',
        ],
        [
            'id' => 7,
            'title' => 'Nepal Emission Inventory (NEEMI)',
            'link_reference' => 'https://www.researchgate.net/profile/Maheswar-Rupakheti/publication/331613262_Nepal_Emission_Inventory_NEEMI_a_high_resolution_technology-based_bottom-up_emissions_inventory_for_Nepal_2001-2016/links/5c841273299bf1268d4c7389/Nepal-Emission-Inventory-NEEMI-a_high_resolution_technology-based_bottom-up_emissions_inventory_for_Nepal_2001-2016.pdf',
        ],
        [
            'id' => 8,
            'title' => 'WRI Indonesia (2021)',
            'link_reference' => 'https://wri-indonesia.org/sites/default/files/Indonesia%20Zero%20Emissions%20Application%20%28EMISI%29-%20Methodology%20for%20Calculating%20Individual%20Emissions%20from%20Goods%20Deliveries%2C%20and%20Marine%20and%20Aviation%20Transport%20v5.pdf',
        ],
        [
            'id' => 9,
            'title' => 'WRI Indonesia (2021)',
            'link_reference' => 'https://wri-indonesia.org/sites/default/files/Indonesia%20Zero%20Emissions%20Application%20%28EMISI%29-%20Methodology%20for%20Calculating%20Individual%20Emissions%20from%20Goods%20Deliveries%2C%20and%20Marine%20and%20Aviation%20Transport%20v5.pdf',
        ],
        [
            'id' => 10,
            'title' => 'WRI Indonesia (2021)',
            'link_reference' => 'https://wri-indonesia.org/sites/default/files/Indonesia%20Zero%20Emissions%20Application%20%28EMISI%29-%20Methodology%20for%20Calculating%20Individual%20Emissions%20from%20Goods%20Deliveries%2C%20and%20Marine%20and%20Aviation%20Transport%20v5.pdf',
        ],
        [
            'id' => 11,
            'title' => 'WRI Indonesia (2020)',
            'link_reference' => 'https://wri-indonesia.org/sites/default/files/TN_Indonesia%20Zero%20Emissions%20Application%20%28EMISI%29.pdf',
        ],
        [
            'id' => 12,
            'title' => 'WRI Indonesia (2020)',
            'link_reference' => 'https://wri-indonesia.org/sites/default/files/TN_Indonesia%20Zero%20Emissions%20Application%20%28EMISI%29.pdf',
        ],
        [
            'id' => 13,
            'title' => 'Survei Lapangan Tuban (Bu Samiun, Bu Uswatun) & WRI Indonesia (2021)',
            'link_reference' => 'https://wri-indonesia.org/sites/default/files/Indonesia%20Zero%20Emissions%20Application%20%28EMISI%29-%20Methodology%20for%20Calculating%20Individual%20Emissions%20from%20Goods%20Deliveries%2C%20and%20Marine%20and%20Aviation%20Transport%20v5.pdf',
        ],
        [
            'id' => 14,
            'title' => 'IPCC Volume 2 Chapter 2 (2006)',
            'link_reference' => 'https://archive.ipcc-nggip.iges.or.jp/public/2006gl/pdf/2_Volume2/V2_2_Ch2_Stationary_Combustion.pdf',
        ],
        [
            'id' => 15,
            'title' => 'IPCC Volume 2 Chapter 2 (2006) & European Union (2023)',
            'link_reference' => "https://archive.ipcc-nggip.iges.or.jp/public/2006gl/pdf/2_Volume2/V2_2_Ch2_Stationary_Combustion.pdf\nhttps://eur-lex.europa.eu/legal-content/EN/TXT/?qid=1789333022459&uri=CELEX:02023R1773-20241031",
        ],
    ];

    public function run(): void
    {
        Source::upsert(
            self::SOURCES,
            uniqueBy: ['id'],
            update: ['title', 'link_reference'],
        );
    }
}
