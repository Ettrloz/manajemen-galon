<?php

namespace Database\Factories;

use App\Models\JadwalKirim;
use App\Models\Pelanggan;
use App\Models\StatusPengiriman;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<JadwalKirim>
 */
class JadwalKirimFactory extends Factory
{
    /** @return array<string, mixed> */
    public function definition(): array
    {
        return [
            'pelanggan_id' => Pelanggan::factory(),
            'tanggal_kirim' => fake()->date(),
            'waktu_kirim' => fake()->time(),
            'jumlah_galon' => fake()->numberBetween(1, 10),
            'alamat_tujuan' => fake()->address(),
            'status_pengiriman_id' => StatusPengiriman::idFor(StatusPengiriman::Dijadwalkan),
        ];
    }
}
