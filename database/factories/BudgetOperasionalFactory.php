<?php

namespace Database\Factories;

use App\Models\BudgetOperasional;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class BudgetOperasionalFactory extends Factory
{
    protected $model = BudgetOperasional::class;

    public function definition(): array
    {
        $kategori = ['pm', 'mbp', 'survey', 'operasional'];
        $jumlah = fake()->randomFloat(2, 5000000, 50000000);
        $tanggalDropping = fake()->dateTimeBetween('-6 months', 'now');

        return [
            'budget_number' => 'BO-' . date('Ymd', $tanggalDropping->getTimestamp()) . '-' . strtoupper(fake()->unique()->bothify('####')),
            'engineer_id' => User::engineers()->inRandomOrder()->first()?->id,
            'kategori' => fake()->randomElement($kategori),
            'jumlah' => $jumlah,
            'saldo_sisa' => $jumlah,
            'tanggal_dropping' => $tanggalDropping,
            'keterangan' => fake()->sentence(10),
            'dropped_by' => User::rss()->inRandomOrder()->first()?->id,
        ];
    }

    public function pm(): static
    {
        return $this->state(fn (array $attributes) => [
            'kategori' => 'pm',
        ]);
    }

    public function mbp(): static
    {
        return $this->state(fn (array $attributes) => [
            'kategori' => 'mbp',
        ]);
    }

    public function partiallyUsed(): static
    {
        return $this->state(function (array $attributes) {
            $used = fake()->randomFloat(2, 0, $attributes['jumlah'] * 0.8);
            return [
                'saldo_sisa' => $attributes['jumlah'] - $used,
            ];
        });
    }

    public function fullyUsed(): static
    {
        return $this->state(fn (array $attributes) => [
            'saldo_sisa' => 0,
        ]);
    }
}
