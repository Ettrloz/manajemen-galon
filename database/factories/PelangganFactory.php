<?php

namespace Database\Factories;

use App\Models\Pelanggan;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Pelanggan>
 */
class PelangganFactory extends Factory
{
    /** @return array<string, mixed> */
    public function definition(): array
    {
        return [
            'nama' => fake()->name(),
            'whatsapp' => fake()->unique()->numerify('08##########'),
            'alamat' => fake()->address(),
            'catatan' => fake()->optional()->sentence(),
        ];
    }
}
