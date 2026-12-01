<?php

namespace Database\Factories;

use App\Models\StatusPengiriman;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<StatusPengiriman>
 */
class StatusPengirimanFactory extends Factory
{
    /** @return array<string, mixed> */
    public function definition(): array
    {
        return [
            'nama_status' => fake()->randomElement(StatusPengiriman::options()),
        ];
    }
}
