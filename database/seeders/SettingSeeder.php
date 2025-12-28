<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Setting;
use Illuminate\Support\Facades\DB;

class SettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('settings')->truncate();

        Setting::create([
            'site_name' => 'Tower BTS Management System',
            'email' => 'contact@towerbts.com',
            'address' => 'Jl. Merdeka No. 123, Jakarta Pusat, DKI Jakarta 10110',
            'phone' => '021-12345678',
            'desc' => 'Sistem Manajemen Tower BTS adalah aplikasi berbasis web yang dirancang untuk mengelola operasional tower BTS, termasuk pengelolaan trouble ticket, budget request, preventive maintenance, dan laporan. Aplikasi ini membantu tim operasional dalam mengelola site, engineer, dan mitra dengan lebih efisien.',
            'logo' => null,
        ]);
    }
}
