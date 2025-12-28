<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Site;
use App\Models\TroubleTicket;
use App\Models\BudgetRequest;
use App\Models\User;
use Carbon\Carbon;

class LightningImpactClaimSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get first admin user for requested_by
        $adminUser = User::where('role_id', 1)->first() ?? User::first();

        // Data Site 1: COMBAT WAHYU FATUFIA (CORRECTIVE - Penimbunan Halaman)
        $site1 = Site::firstOrCreate(
            ['site_id' => 'COMBAT_WAHYU_FATUFIA'],
            [
                'site_name' => 'COMBAT WAHYU FATUFIA',
                'alamat' => 'Kec. Bahodopi, Kabupaten Morowali, Sulawesi Tengah 94974',
                'latitude' => -2.901643,
                'longitude' => 122.112147,
                'area' => 'Morowali',
                'region' => 'Sulawesi Tengah',
                'status' => 'active',
                'created_at' => Carbon::parse('2025-09-19'),
            ]
        );

        // Ticket untuk Site 1 - CORRECTIVE (bukan imbas petir)
        $ticket1 = TroubleTicket::create([
            'ticket_number' => 'CORR-' . date('Ymd') . '-001',
            'site_id' => $site1->id,
            'judul_masalah' => 'CORRECTIVE - Penimbunan Halaman Site',
            'jenis_tt' => 'corrective',
            'source' => 'internal_mitratel',
            'deskripsi_masalah' => 'Project CORRECTIVE untuk penimbunan halaman site COMBAT WAHYU FATUFIA. Dikerjakan pada tanggal 19 September 2025. Mitra: PT. AMALA',
            'lokasi' => 'Kec. Bahodopi, Kabupaten Morowali, Sulawesi Tengah',
            'prioritas' => 'medium',
            'status' => 'completed',
            'assigned_at' => Carbon::parse('2025-09-15'),
            'started_at' => Carbon::parse('2025-09-19'),
            'completed_at' => Carbon::parse('2025-09-19'),
        ]);

        // Budget Request untuk Site 1 (CORRECTIVE - tidak ada BOQ di PDF)
        $budgetRequest1 = BudgetRequest::create([
            'request_number' => 'CORR_COMBAT_20250919',
            'referensi_type' => 'trouble_ticket',
            'referensi_id' => $ticket1->id,
            'trouble_ticket_id' => $ticket1->id,
            'detil_spesifikasi' => 'Project CORRECTIVE: Penimbunan Halaman Site COMBAT WAHYU FATUFIA
Mitra: PT. AMALA
Lokasi: Kec. Bahodopi, Kabupaten Morowali, Sulawesi Tengah 94974
Tanggal Pelaksanaan: 19 September 2025',
            'estimasi_biaya' => 0, // Tidak ada data biaya di PDF
            'status' => 'approved',
            'requested_by' => $adminUser->id,
            'reviewed_at' => Carbon::parse('2025-09-16'),
            'confirmed_at' => Carbon::parse('2025-09-19'),
            'created_at' => Carbon::parse('2025-09-15'),
        ]);

        // Data Site 2: 3G_BARA PALOPO (IMBAS PETIR)
        $site2 = Site::firstOrCreate(
            ['site_id' => '14XL04B0086'],
            [
                'site_name' => '3G_BARA PALOPO',
                'alamat' => 'Jl. Tupai, Kel. Balandai, Kec. Bara, Kota Palopo',
                'latitude' => -2.61493,
                'longitude' => 120.37725,
                'area' => 'Palopo',
                'region' => 'Sulawesi Selatan',
                'status' => 'active',
                'created_at' => Carbon::parse('2025-10-21'),
            ]
        );

        // Ticket untuk Site 2 - Lightning Impact
        $ticket2 = TroubleTicket::create([
            'ticket_number' => 'IMP-' . date('Ymd') . '-001',
            'site_id' => $site2->id,
            'judul_masalah' => 'Lightning Impact - 3G_BARA PALOPO',
            'jenis_tt' => 'imbas_petir',
            'source' => 'tenant',
            'deskripsi_masalah' => 'Kejadian sambaran petir pada tanggal 21 Oktober 2025 pukul 19:06:32 WITA. Jenis CG Negatif. Koordinat: 120.379306° E, 2.634512° S. Menyebabkan kerusakan elektronik pada 4 warga sekitar tower. Reported by: PT. AMALA',
            'lokasi' => 'Jl. Tupai, Kel. Balandai, Kec. Bara, Kota Palopo',
            'prioritas' => 'high',
            'status' => 'completed',
            'assigned_at' => Carbon::parse('2025-10-21 19:06:32'),
            'started_at' => Carbon::parse('2025-11-04'),
            'completed_at' => Carbon::parse('2025-11-09'),
        ]);

        // Budget Request untuk Site 2
        $budgetRequest2 = BudgetRequest::create([
            'request_number' => 'DMT_IMP_20251111_bef1',
            'referensi_type' => 'trouble_ticket',
            'referensi_id' => $ticket2->id,
            'trouble_ticket_id' => $ticket2->id,
            'detil_spesifikasi' => 'Kompensasi ganti rugi elektronik warga terdampak imbas petir - 3G_BARA PALOPO:
- FIANTRIO PUTRA: 2x TV 32 Inch Sharp (Rp 5,000,000)
- MUH AL. FATH S: 1x TV 32 Inch Sharp (Rp 2,500,000)
- ALLA: 1x TV 32 Inch Toshiba (Rp 2,500,000)
- MURSALIM: 1x TV 24 Inch Sharp (Rp 1,950,000)
Total Barang: Rp 11,950,000
Management Fee: Rp 871,500
BMKG: Rp 500,000',
            'estimasi_biaya' => 13321500,
            'status' => 'approved',
            'requested_by' => $adminUser->id,
            'reviewed_at' => Carbon::parse('2025-11-05'),
            'confirmed_at' => Carbon::parse('2025-11-09'),
            'created_at' => Carbon::parse('2025-11-04'),
        ]);

        // Data Site 3: TOWUTI (IMBAS PETIR)
        $site3 = Site::firstOrCreate(
            ['site_id' => '23TS09C0010'],
            [
                'site_name' => 'TOWUTI',
                'alamat' => 'Desa Matompi, Kec. Towuti, Kab. Luwu Timur',
                'latitude' => -2.645193,
                'longitude' => 121.388069,
                'area' => 'Luwu Timur',
                'region' => 'Sulawesi Selatan',
                'status' => 'active',
                'created_at' => Carbon::parse('2025-10-26'),
            ]
        );

        $ticket3 = TroubleTicket::create([
            'ticket_number' => 'IMP-' . date('Ymd') . '-002',
            'site_id' => $site3->id,
            'judul_masalah' => 'Lightning Impact - TOWUTI',
            'jenis_tt' => 'imbas_petir',
            'source' => 'tenant',
            'deskripsi_masalah' => 'Kejadian sambaran petir pada tanggal 26 Oktober 2025 pukul 16:47:47 WITA. Jenis CG Positif. Koordinat: 121.344641° E, 2.659772° S. Menyebabkan kerusakan elektronik pada warga sekitar tower. Reported by: PT. AMALA',
            'lokasi' => 'Desa Matompi, Kec. Towuti, Kab. Luwu Timur',
            'prioritas' => 'high',
            'status' => 'completed',
            'assigned_at' => Carbon::parse('2025-10-26 16:47:47'),
            'started_at' => Carbon::parse('2025-11-05'),
            'completed_at' => Carbon::parse('2025-11-08'),
        ]);

        $budgetRequest3 = BudgetRequest::create([
            'request_number' => 'DMT_IMP_20251108_56c6',
            'referensi_type' => 'trouble_ticket',
            'referensi_id' => $ticket3->id,
            'trouble_ticket_id' => $ticket3->id,
            'detil_spesifikasi' => 'Kompensasi ganti rugi elektronik warga terdampak imbas petir - TOWUTI:
- ALFATUR RAHMAN:
  • 1x TV 32 Inch (Rp 2,500,000)
  • 1x AC 1 PK (Rp 7,177,735)
  • 4x Lampu Sorot (Rp 2,970,056)
  • 1x Module AC 1 PK (Rp 2,153,321)
Total Barang: Rp 14,801,112
Management Fee: Rp 1,071,078
BMKG: Rp 500,000',
            'estimasi_biaya' => 16372190,
            'status' => 'approved',
            'requested_by' => $adminUser->id,
            'reviewed_at' => Carbon::parse('2025-11-06'),
            'confirmed_at' => Carbon::parse('2025-11-08'),
            'created_at' => Carbon::parse('2025-11-05'),
        ]);

        // Data Site 4: DMT Manurung Angkona (IMBAS PETIR)
        $site4 = Site::firstOrCreate(
            ['site_id' => '11TS03B2660'],
            [
                'site_name' => 'DMT Manurung Angkona',
                'alamat' => 'Desa Manurung, Kec. Malili, Kab. Luwu Timur',
                'latitude' => -2.58848,
                'longitude' => 121.00399,
                'area' => 'Luwu Timur',
                'region' => 'Sulawesi Selatan',
                'status' => 'active',
                'created_at' => Carbon::parse('2025-10-21'),
            ]
        );

        $ticket4 = TroubleTicket::create([
            'ticket_number' => 'IMP-' . date('Ymd') . '-003',
            'site_id' => $site4->id,
            'judul_masalah' => 'Lightning Impact - DMT Manurung Angkona',
            'jenis_tt' => 'imbas_petir',
            'source' => 'tenant',
            'deskripsi_masalah' => 'Kejadian sambaran petir pada tanggal 21 Oktober 2025 pukul 15:47:24 WITA. Jenis CG Negatif. Koordinat: 121.024222° E, 2.569427° S. Menyebabkan kerusakan elektronik pada 3 warga sekitar tower. Reported by: PT. AMALA',
            'lokasi' => 'Desa Manurung, Kec. Malili, Kab. Luwu Timur',
            'prioritas' => 'high',
            'status' => 'completed',
            'assigned_at' => Carbon::parse('2025-10-21 15:47:24'),
            'started_at' => Carbon::parse('2025-11-06'),
            'completed_at' => Carbon::parse('2025-11-08'),
        ]);

        $budgetRequest4 = BudgetRequest::create([
            'request_number' => 'DMT_IMP_20251111_fce1',
            'referensi_type' => 'trouble_ticket',
            'referensi_id' => $ticket4->id,
            'trouble_ticket_id' => $ticket4->id,
            'detil_spesifikasi' => 'Kompensasi ganti rugi elektronik warga terdampak imbas petir - DMT Manurung Angkona:
- HASNA:
  • 1x TV 24 Inch Sharp (Rp 1,950,000)
  • 1x Kulkas 1 Pintu Sharp (Rp 1,977,500)
- NASRUM:
  • 1x Kulkas 2 Pintu LG (Rp 3,051,000)
- TINA:
  • 1x TV 24 Inch Sharp (Rp 1,950,000)
  • 1x Kulkas 2 Pintu Sharp (Rp 2,429,500)
  • 3x Kipas Angin Miyako (Rp 1,356,000)
Total Barang: Rp 12,714,000
Management Fee: Rp 924,980
BMKG: Rp 500,000',
            'estimasi_biaya' => 14138980,
            'status' => 'approved',
            'requested_by' => $adminUser->id,
            'reviewed_at' => Carbon::parse('2025-11-07'),
            'confirmed_at' => Carbon::parse('2025-11-08'),
            'created_at' => Carbon::parse('2025-11-06'),
        ]);

        $this->command->info('Data seeded successfully!');
        $this->command->info('- Site 1: COMBAT WAHYU FATUFIA (CORRECTIVE - Penimbunan Halaman)');
        $this->command->info('- Site 2: 3G_BARA PALOPO (4 warga, Rp 13,321,500)');
        $this->command->info('- Site 3: TOWUTI (1 warga, Rp 16,372,190)');
        $this->command->info('- Site 4: DMT Manurung Angkona (3 warga, Rp 14,138,980)');
        $this->command->info('Total Budget Imbas Petir: Rp ' . number_format(13321500 + 16372190 + 14138980, 0, ',', '.'));
    }
}
