<?php

namespace Database\Seeders;

use App\Models\SpecialTeam;
use Illuminate\Database\Seeder;

class SpecialTeamSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $teams = [
            // Tim Civil
            [
                'team_name' => 'CV. Bangun Cipta Mandiri',
                'team_type' => 'civil',
                'area_kerja' => 'Jakarta',
                'is_active' => true,
            ],
            [
                'team_name' => 'PT. Jaya Konstruksi Indonesia',
                'team_type' => 'civil',
                'area_kerja' => 'Bandung',
                'is_active' => true,
            ],
            [
                'team_name' => 'CV. Mitra Bangunan Sejahtera',
                'team_type' => 'civil',
                'area_kerja' => 'Surabaya',
                'is_active' => true,
            ],
            [
                'team_name' => 'PT. Karya Civil Engineering',
                'team_type' => 'civil',
                'area_kerja' => 'Semarang',
                'is_active' => true,
            ],
            [
                'team_name' => 'CV. Pelita Konstruksi',
                'team_type' => 'civil',
                'area_kerja' => 'Yogyakarta',
                'is_active' => true,
            ],

            // Tim Elektrik
            [
                'team_name' => 'PT. Listrik Nusantara Teknik',
                'team_type' => 'elektrik',
                'area_kerja' => 'Jakarta',
                'is_active' => true,
            ],
            [
                'team_name' => 'CV. Cahaya Electric Solution',
                'team_type' => 'elektrik',
                'area_kerja' => 'Bandung',
                'is_active' => true,
            ],
            [
                'team_name' => 'PT. Energi Prima Electric',
                'team_type' => 'elektrik',
                'area_kerja' => 'Surabaya',
                'is_active' => true,
            ],
            [
                'team_name' => 'CV. Mega Watt Engineering',
                'team_type' => 'elektrik',
                'area_kerja' => 'Medan',
                'is_active' => true,
            ],
            [
                'team_name' => 'PT. Voltage Control System',
                'team_type' => 'elektrik',
                'area_kerja' => 'Makassar',
                'is_active' => true,
            ],

            // Tim Mekanikal
            [
                'team_name' => 'PT. Mekanika Jaya Abadi',
                'team_type' => 'mekanikal',
                'area_kerja' => 'Jakarta',
                'is_active' => true,
            ],
            [
                'team_name' => 'CV. Teknik Mesin Indonesia',
                'team_type' => 'mekanikal',
                'area_kerja' => 'Bandung',
                'is_active' => true,
            ],
            [
                'team_name' => 'PT. Engineering Solution Plus',
                'team_type' => 'mekanikal',
                'area_kerja' => 'Surabaya',
                'is_active' => true,
            ],
            [
                'team_name' => 'CV. Prima Mechanical Service',
                'team_type' => 'mekanikal',
                'area_kerja' => 'Semarang',
                'is_active' => true,
            ],
            [
                'team_name' => 'PT. Inti Mekanik Nusantara',
                'team_type' => 'mekanikal',
                'area_kerja' => 'Bali',
                'is_active' => true,
            ],

            // Tim Lainnya
            [
                'team_name' => 'PT. Multi Service Engineering',
                'team_type' => 'lainnya',
                'area_kerja' => 'Jakarta',
                'is_active' => true,
            ],
            [
                'team_name' => 'CV. General Maintenance Team',
                'team_type' => 'lainnya',
                'area_kerja' => 'Bandung',
                'is_active' => true,
            ],
            [
                'team_name' => 'PT. Integrated Facility Service',
                'team_type' => 'lainnya',
                'area_kerja' => 'Surabaya',
                'is_active' => true,
            ],

            // Tim tidak aktif (untuk contoh)
            [
                'team_name' => 'CV. Bintang Konstruksi (Non-Aktif)',
                'team_type' => 'civil',
                'area_kerja' => 'Jakarta',
                'is_active' => false,
            ],
            [
                'team_name' => 'PT. Elektro Mandiri (Non-Aktif)',
                'team_type' => 'elektrik',
                'area_kerja' => 'Bandung',
                'is_active' => false,
            ],
        ];

        foreach ($teams as $team) {
            SpecialTeam::create($team);
        }
    }
}
