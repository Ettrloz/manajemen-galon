<?php

namespace Database\Factories;

use App\Enums\MutasiJenis;
use App\Models\MutasiStok;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<MutasiStok>
 */
class MutasiStokFactory extends Factory
{
    /** @return array<string, mixed> */
    public function definition(): array
    {
        return [
            'tanggal' => fake()->date(),
            'jenis' => MutasiJenis::Masuk,
            'pencatat_id' => User::factory(),
            'keterangan' => fake()->optional()->sentence(),
            'jumlah' => fake()->numberBetween(1, 20),
        ];
    }

    public function keluar(): static
    {
        return $this->state(fn (array $attributes) => [
            'jenis' => MutasiJenis::Keluar,
        ]);
    }
}
