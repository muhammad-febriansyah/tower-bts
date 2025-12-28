<?php

namespace Database\Factories;

use App\Models\Site;
use App\Models\TroubleTicket;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class TroubleTicketFactory extends Factory
{
    protected $model = TroubleTicket::class;

    public function definition(): array
    {
        $jenisTT = ['kebersihan', 'perbaikan_lumpsum', 'corrective', 'corrective_cme', 'jasa', 'imbas_petir', 'pengisian_bbm', 'mbp'];
        $prioritas = ['low', 'medium', 'high', 'critical'];
        $status = ['open', 'in_progress', 'pending', 'closed'];
        $source = ['tenant', 'internal_mitratel', 'mbp', 'preventive'];

        $site = Site::inRandomOrder()->first();
        $createdAt = fake()->dateTimeBetween('-6 months', 'now');

        return [
            'ticket_number' => 'TT-' . date('Ymd', $createdAt->getTimestamp()) . '-' . strtoupper(fake()->unique()->bothify('####')),
            'jenis_tt' => fake()->randomElement($jenisTT),
            'source' => fake()->randomElement($source),
            'deskripsi_masalah' => fake()->sentence(10),
            'lokasi' => $site?->alamat ?? fake()->address(),
            'site_id' => $site?->id,
            'status' => fake()->randomElement($status),
            'prioritas' => fake()->randomElement($prioritas),
            'need_special_team' => fake()->boolean(20),
            'engineer_id' => null,
            'created_by' => User::inRandomOrder()->first()?->id,
            'assigned_at' => null,
            'started_at' => null,
            'completed_at' => null,
            'created_at' => $createdAt,
            'updated_at' => $createdAt,
        ];
    }

    public function open(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'open',
            'engineer_id' => null,
            'assigned_at' => null,
            'started_at' => null,
            'completed_at' => null,
        ]);
    }

    public function assigned(): static
    {
        return $this->state(function (array $attributes) {
            $assignedAt = fake()->dateTimeBetween($attributes['created_at'], 'now');
            return [
                'status' => 'open',
                'engineer_id' => User::engineers()->inRandomOrder()->first()?->id,
                'assigned_at' => $assignedAt,
                'started_at' => null,
                'completed_at' => null,
            ];
        });
    }

    public function inProgress(): static
    {
        return $this->state(function (array $attributes) {
            $assignedAt = fake()->dateTimeBetween($attributes['created_at'], 'now');
            $startedAt = fake()->dateTimeBetween($assignedAt, 'now');
            return [
                'status' => 'in_progress',
                'engineer_id' => User::engineers()->inRandomOrder()->first()?->id,
                'assigned_at' => $assignedAt,
                'started_at' => $startedAt,
                'completed_at' => null,
            ];
        });
    }

    public function closed(): static
    {
        return $this->state(function (array $attributes) {
            $assignedAt = fake()->dateTimeBetween($attributes['created_at'], 'now');
            $startedAt = fake()->dateTimeBetween($assignedAt, 'now');
            $completedAt = fake()->dateTimeBetween($startedAt, 'now');
            return [
                'status' => 'closed',
                'engineer_id' => User::engineers()->inRandomOrder()->first()?->id,
                'assigned_at' => $assignedAt,
                'started_at' => $startedAt,
                'completed_at' => $completedAt,
            ];
        });
    }

    public function highPriority(): static
    {
        return $this->state(fn (array $attributes) => [
            'prioritas' => 'high',
        ]);
    }

    public function critical(): static
    {
        return $this->state(fn (array $attributes) => [
            'prioritas' => 'critical',
        ]);
    }
}
