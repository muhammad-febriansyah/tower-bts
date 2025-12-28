<?php

namespace Database\Factories;

use App\Models\AsetLumpsum;
use App\Models\Site;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class AsetLumpsumFactory extends Factory
{
    protected $model = AsetLumpsum::class;

    public function definition(): array
    {
        $merks = ['Huawei', 'ZTE', 'Nokia', 'Ericsson', 'Samsung', 'Cisco'];
        $jenisAset = ['Rectifier', 'Battery', 'Generator', 'AC', 'Panel', 'Antenna', 'Radio', 'BBU', 'RRU'];
        $status = ['baik', 'rusak'];
        $kategori = ['Elektronik', 'Mekanik', 'Infrastruktur', 'Lainnya'];

        $site = Site::inRandomOrder()->first();

        return [
            'site_id' => $site?->id,
            'merk' => fake()->randomElement($merks),
            'jenis' => fake()->randomElement($jenisAset),
            'kategori' => fake()->randomElement($kategori),
            'serial_number' => strtoupper(fake()->bothify('SN-????-####-????')),
            'foto_awal' => null,
            'status' => fake()->randomElement($status),
            'keterangan' => fake()->sentence(10),
            'created_by' => User::engineers()->inRandomOrder()->first()?->id,
        ];
    }

    public function baik(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'baik',
        ]);
    }

    public function rusak(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'rusak',
        ]);
    }

    public function maintenance(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'maintenance',
        ]);
    }
}
