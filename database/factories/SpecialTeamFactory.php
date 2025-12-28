<?php

namespace Database\Factories;

use App\Models\SpecialTeam;
use Illuminate\Database\Eloquent\Factories\Factory;

class SpecialTeamFactory extends Factory
{
    protected $model = SpecialTeam::class;

    public function definition(): array
    {
        $teamTypes = ['civil', 'elektrik', 'mekanikal', 'lainnya'];
        $areas = ['Jakarta', 'Bandung', 'Surabaya', 'Semarang', 'Yogyakarta', 'Medan', 'Makassar', 'Palembang'];

        $teamType = fake()->randomElement($teamTypes);
        $area = fake()->randomElement($areas);

        return [
            'team_name' => 'Tim ' . ucfirst($teamType) . ' ' . $area,
            'team_type' => $teamType,
            'area_kerja' => $area,
            'is_active' => fake()->boolean(90),
        ];
    }

    public function active(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_active' => true,
        ]);
    }

    public function inactive(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_active' => false,
        ]);
    }

    public function civil(): static
    {
        return $this->state(fn (array $attributes) => [
            'team_type' => 'civil',
            'team_name' => 'Tim Civil ' . $attributes['area_kerja'],
        ]);
    }

    public function elektrik(): static
    {
        return $this->state(fn (array $attributes) => [
            'team_type' => 'elektrik',
            'team_name' => 'Tim Elektrik ' . $attributes['area_kerja'],
        ]);
    }

    public function mekanikal(): static
    {
        return $this->state(fn (array $attributes) => [
            'team_type' => 'mekanikal',
            'team_name' => 'Tim Mekanikal ' . $attributes['area_kerja'],
        ]);
    }
}
