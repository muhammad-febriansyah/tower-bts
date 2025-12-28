<?php

namespace Database\Factories;

use App\Models\MbpRequest;
use App\Models\Site;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class MbpRequestFactory extends Factory
{
    protected $model = MbpRequest::class;

    public function definition(): array
    {
        $status = ['requested', 'submitted', 'assigned', 'on_progress', 'completed', 'cancelled'];
        $site = Site::inRandomOrder()->first();
        $submittedAt = fake()->dateTimeBetween('-3 months', 'now');

        return [
            'mbp_number' => 'MBP-' . date('Ymd', $submittedAt->getTimestamp()) . '-' . strtoupper(fake()->unique()->bothify('####')),
            'site_id' => $site?->id,
            'keterangan_gangguan' => fake()->sentence(15),
            'status' => fake()->randomElement($status),
            'hd_rss_id' => User::hdRss()->inRandomOrder()->first()?->id,
            'submitted_at' => $submittedAt,
            'engineer_id' => null,
            'assigned_at' => null,
            'latitude_setup' => null,
            'longitude_setup' => null,
            'setup_at' => null,
            'foto_instalasi' => null,
            'catatan_engineer' => null,
            'completed_at' => null,
        ];
    }

    public function submitted(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'submitted',
            'engineer_id' => null,
            'assigned_at' => null,
        ]);
    }

    public function assigned(): static
    {
        return $this->state(function (array $attributes) {
            $assignedAt = fake()->dateTimeBetween($attributes['submitted_at'], 'now');
            return [
                'status' => 'assigned',
                'engineer_id' => User::engineers()->inRandomOrder()->first()?->id,
                'assigned_at' => $assignedAt,
            ];
        });
    }

    public function onProgress(): static
    {
        return $this->state(function (array $attributes) {
            $assignedAt = fake()->dateTimeBetween($attributes['submitted_at'], 'now');
            $setupAt = fake()->dateTimeBetween($assignedAt, 'now');
            return [
                'status' => 'on_progress',
                'engineer_id' => User::engineers()->inRandomOrder()->first()?->id,
                'assigned_at' => $assignedAt,
                'setup_at' => $setupAt,
                'latitude_setup' => fake()->latitude(-10, 5),
                'longitude_setup' => fake()->longitude(95, 141),
            ];
        });
    }

    public function completed(): static
    {
        return $this->state(function (array $attributes) {
            $assignedAt = fake()->dateTimeBetween($attributes['submitted_at'], 'now');
            $setupAt = fake()->dateTimeBetween($assignedAt, 'now');
            $completedAt = fake()->dateTimeBetween($setupAt, 'now');
            return [
                'status' => 'completed',
                'engineer_id' => User::engineers()->inRandomOrder()->first()?->id,
                'assigned_at' => $assignedAt,
                'setup_at' => $setupAt,
                'latitude_setup' => fake()->latitude(-10, 5),
                'longitude_setup' => fake()->longitude(95, 141),
                'completed_at' => $completedAt,
                'catatan_engineer' => fake()->sentence(10),
            ];
        });
    }
}
