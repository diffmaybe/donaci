<?php

namespace Database\Seeders;

use App\Models\CampaignCategory;
use Illuminate\Database\Seeder;

class CampaignCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Peduli Lansia & Dhuafa',
                'slug' => 'peduli-lansia',
                'icon' => 'heart',
                'description' => 'Program bantuan pangan, kesehatan, dan tempat tinggal layak untuk kakek-nenek dhuafa sebatang kara.',
                'is_active' => true,
            ],
            [
                'name' => 'Zakat Maal & Fitrah',
                'slug' => 'zakat',
                'icon' => 'banknotes',
                'description' => 'Tunaikan kewajiban zakat harta Anda untuk 8 asnaf yang berhak menerimanya.',
                'is_active' => true,
            ],
            [
                'name' => 'Kesehatan & Pengobatan',
                'slug' => 'kesehatan',
                'icon' => 'shield-check',
                'description' => 'Bantuan biaya operasi dan pengobatan untuk pasien keluarga kurang mampu.',
                'is_active' => true,
            ],
            [
                'name' => 'Pendidikan Yatim',
                'slug' => 'pendidikan-yatim',
                'icon' => 'academic-cap',
                'description' => 'Beasiswa dan perlengkapan sekolah untuk anak-anak yatim piatu berprestasi.',
                'is_active' => true,
            ],
            [
                'name' => 'Tanggap Bencana',
                'slug' => 'tanggap-bencana',
                'icon' => 'exclamation-triangle',
                'description' => 'Bantuan darurat logistik dan dapur umum untuk saudara kita terdampak bencana.',
                'is_active' => true,
            ],
        ];

        foreach ($categories as $cat) {
            CampaignCategory::updateOrCreate(['slug' => $cat['slug']], $cat);
        }
    }
}
