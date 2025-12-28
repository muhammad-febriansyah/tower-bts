<?php

namespace Database\Factories;

use App\Models\Site;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class SiteFactory extends Factory
{
    protected $model = Site::class;

    public function definition(): array
    {
        $areas = ['Jakarta', 'Bandung', 'Surabaya', 'Semarang', 'Yogyakarta', 'Medan', 'Makassar', 'Palembang'];
        $regions = ['Region 1', 'Region 2', 'Region 3', 'Region 4', 'Region 5'];
        $area = fake()->randomElement($areas);

        return [
            'site_id' => 'SITE-' . strtoupper(fake()->unique()->bothify('???###')),
            'site_name' => 'Tower ' . fake()->city() . ' ' . fake()->randomNumber(2),
            'area' => $area,
            'region' => fake()->randomElement($regions),
            'alamat' => fake()->address(),
            'latitude' => fake()->latitude(-10, 5),
            'longitude' => fake()->longitude(95, 141),
            'status' => fake()->randomElement(['active', 'inactive', 'maintenance']),
            'pic_engineer_id' => null,
        ];
    }

    public function active(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'active',
        ]);
    }

    public function inactive(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'inactive',
        ]);
    }

    public function maintenance(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'maintenance',
        ]);
    }

    public function withPicEngineer(): static
    {
        return $this->state(fn (array $attributes) => [
            'pic_engineer_id' => User::engineers()->inRandomOrder()->first()?->id,
        ]);
    }
}
