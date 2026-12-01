<?php

namespace Database\Factories;

use App\Enums\TransaksiStatus;
use App\Models\Pelanggan;
use App\Models\Transaksi;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Transaksi>
 */
class TransaksiFactory extends Factory
{
    /** @return array<string, mixed> */
    public function definition(): array
    {
        $jumlahGalon = fake()->numberBetween(1, 10);
        $hargaSatuan = fake()->numberBetween(20000, 40000);

        return [
            'pelanggan_id' => Pelanggan::factory(),
            'tanggal' => fake()->date(),
            'jumlah_galon' => $jumlahGalon,
            'harga_satuan' => $hargaSatuan,
            'total_harga' => $jumlahGalon * $hargaSatuan,
            'status' => TransaksiStatus::Selesai,
        ];
    }
}
