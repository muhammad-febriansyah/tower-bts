<?php

namespace Database\Factories;

use App\Models\BudgetOperasional;
use App\Models\BudgetRealisasi;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class BudgetRealisasiFactory extends Factory
{
    protected $model = BudgetRealisasi::class;

    public function definition(): array
    {
        $kategoriBiaya = ['bbm', 'transport', 'material', 'jasa', 'lainnya'];
        $tanggalRealisasi = fake()->dateTimeBetween('-3 months', 'now');

        return [
            'realisasi_number' => 'BR-' . date('Ymd', $tanggalRealisasi->getTimestamp()) . '-' . strtoupper(fake()->unique()->bothify('####')),
            'budget_operasional_id' => BudgetOperasional::inRandomOrder()->first()?->id,
            'kategori_biaya' => fake()->randomElement($kategoriBiaya),
            'jumlah' => fake()->randomFloat(2, 50000, 5000000),
            'keterangan' => fake()->sentence(12),
            'latitude' => fake()->latitude(-10, 5),
            'longitude' => fake()->longitude(95, 141),
            'lokasi_name' => fake()->city(),
            'foto_bukti' => null,
            'nota_bukti' => null,
            'tanggal_realisasi' => $tanggalRealisasi,
            'created_by' => User::engineers()->inRandomOrder()->first()?->id,
        ];
    }

    public function bbm(): static
    {
        return $this->state(fn (array $attributes) => [
            'kategori_biaya' => 'bbm',
        ]);
    }

    public function material(): static
    {
        return $this->state(fn (array $attributes) => [
            'kategori_biaya' => 'material',
        ]);
    }

    public function transport(): static
    {
        return $this->state(fn (array $attributes) => [
            'kategori_biaya' => 'transport',
        ]);
    }
}
