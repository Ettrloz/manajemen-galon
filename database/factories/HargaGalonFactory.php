<?php

namespace Database\Factories;

use App\Models\HargaGalon;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<HargaGalon>
 */
class HargaGalonFactory extends Factory
{
    protected $model = HargaGalon::class;

    /** @return array<string, mixed> */
    public function definition(): array
    {
        return [
            'harga' => fake()->numberBetween(20000, 50000),
            'tanggal_berlaku' => fake()->date(),
            'is_active' => false,
        ];
    }

    public function active(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_active' => true,
        ]);
    }
}
