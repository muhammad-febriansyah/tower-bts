<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\TicketType;

class TicketTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $ticketTypes = [
            [
                'name' => 'Kebersihan',
                'code' => 'kebersihan',
                'description' => 'Ticket untuk pekerjaan kebersihan site',
                'is_active' => true,
                'order' => 1,
            ],
            [
                'name' => 'Perbaikan Lumpsum',
                'code' => 'perbaikan_lumpsum',
                'description' => 'Ticket untuk perbaikan dengan sistem lumpsum',
                'is_active' => true,
                'order' => 2,
            ],
            [
                'name' => 'Corrective',
                'code' => 'corrective',
                'description' => 'Ticket untuk perbaikan corrective maintenance',
                'is_active' => true,
                'order' => 3,
            ],
            [
                'name' => 'Corrective CME',
                'code' => 'corrective_cme',
                'description' => 'Ticket untuk corrective maintenance CME',
                'is_active' => true,
                'order' => 4,
            ],
            [
                'name' => 'Jasa',
                'code' => 'jasa',
                'description' => 'Ticket untuk pekerjaan jasa',
                'is_active' => true,
                'order' => 5,
            ],
            [
                'name' => 'Imbas Petir',
                'code' => 'imbas_petir',
                'description' => 'Ticket untuk penanganan imbas petir',
                'is_active' => true,
                'order' => 6,
            ],
            [
                'name' => 'Pengisian BBM',
                'code' => 'pengisian_bbm',
                'description' => 'Ticket untuk pengisian bahan bakar minyak',
                'is_active' => true,
                'order' => 7,
            ],
            [
                'name' => 'MBP',
                'code' => 'mbp',
                'description' => 'Ticket untuk Mobile Backup Power',
                'is_active' => true,
                'order' => 8,
            ],
        ];

        foreach ($ticketTypes as $type) {
            TicketType::updateOrCreate(
                ['code' => $type['code']],
                $type
            );
        }
    }
}
