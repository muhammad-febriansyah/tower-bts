<?php

namespace Database\Factories;

use App\Models\AsetLumpsum;
use App\Models\BudgetRequest;
use App\Models\TroubleTicket;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class BudgetRequestFactory extends Factory
{
    protected $model = BudgetRequest::class;

    public function definition(): array
    {
        $status = ['pending', 'approved', 'rejected', 'transferred'];
        $createdAt = fake()->dateTimeBetween('-3 months', 'now');

        return [
            'request_number' => 'BR-' . date('Ymd', $createdAt->getTimestamp()) . '-' . strtoupper(fake()->unique()->bothify('####')),
            'referensi_type' => null,
            'referensi_id' => null,
            'trouble_ticket_id' => null,
            'aset_lumpsum_id' => null,
            'detil_spesifikasi' => fake()->sentence(15),
            'estimasi_biaya' => fake()->randomFloat(2, 500000, 50000000),
            'status' => fake()->randomElement($status),
            'catatan_rss' => null,
            'requested_by' => User::engineers()->inRandomOrder()->first()?->id,
            'reviewed_by' => null,
            'reviewed_at' => null,
            'created_at' => $createdAt,
            'updated_at' => $createdAt,
        ];
    }

    public function forTroubleTicket(): static
    {
        return $this->state(fn (array $attributes) => [
            'trouble_ticket_id' => TroubleTicket::inRandomOrder()->first()?->id,
            'referensi_type' => 'trouble_ticket',
            'referensi_id' => TroubleTicket::inRandomOrder()->first()?->id,
        ]);
    }

    public function forAsetLumpsum(): static
    {
        return $this->state(fn (array $attributes) => [
            'aset_lumpsum_id' => AsetLumpsum::inRandomOrder()->first()?->id,
            'referensi_type' => 'preventive_maintenance',
            'referensi_id' => AsetLumpsum::inRandomOrder()->first()?->id,
        ]);
    }

    public function pending(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'pending',
            'reviewed_by' => null,
            'reviewed_at' => null,
            'catatan_rss' => null,
        ]);
    }

    public function approved(): static
    {
        return $this->state(function (array $attributes) {
            $reviewedAt = fake()->dateTimeBetween($attributes['created_at'], 'now');
            return [
                'status' => 'approved',
                'reviewed_by' => User::rss()->inRandomOrder()->first()?->id,
                'reviewed_at' => $reviewedAt,
                'catatan_rss' => fake()->sentence(8),
            ];
        });
    }

    public function rejected(): static
    {
        return $this->state(function (array $attributes) {
            $reviewedAt = fake()->dateTimeBetween($attributes['created_at'], 'now');
            return [
                'status' => 'rejected',
                'reviewed_by' => User::rss()->inRandomOrder()->first()?->id,
                'reviewed_at' => $reviewedAt,
                'catatan_rss' => fake()->sentence(8),
            ];
        });
    }

    public function transferred(): static
    {
        return $this->state(function (array $attributes) {
            $reviewedAt = fake()->dateTimeBetween($attributes['created_at'], 'now');
            return [
                'status' => 'transferred',
                'reviewed_by' => User::rss()->inRandomOrder()->first()?->id,
                'reviewed_at' => $reviewedAt,
                'catatan_rss' => fake()->sentence(8),
            ];
        });
    }
}
