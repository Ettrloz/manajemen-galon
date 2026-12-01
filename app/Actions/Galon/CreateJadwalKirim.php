<?php

namespace App\Actions\Galon;

use App\Models\HargaGalon;
use App\Models\JadwalKirim;
use App\Models\Pelanggan;
use App\Models\StatusPengiriman;
use Illuminate\Validation\ValidationException;

final class CreateJadwalKirim
{
    /**
     * @param  array{pelanggan_id: int, tanggal_kirim: string, waktu_kirim: string, jumlah_galon: int, alamat_tujuan?: string|null}  $data
     */
    public function handle(array $data): JadwalKirim
    {
        $jumlahGalon = (int) $data['jumlah_galon'];

        if ($jumlahGalon < 1) {
            throw ValidationException::withMessages(['jumlah_galon' => 'Jumlah galon minimal 1.']);
        }

        HargaGalon::active()->firstOrFail();

        $pelanggan = Pelanggan::findOrFail((int) $data['pelanggan_id']);

        return JadwalKirim::create([
            'pelanggan_id' => $pelanggan->id,
            'tanggal_kirim' => $data['tanggal_kirim'],
            'waktu_kirim' => $data['waktu_kirim'],
            'jumlah_galon' => $jumlahGalon,
            'alamat_tujuan' => $data['alamat_tujuan'] ?? $pelanggan->alamat,
            'status_pengiriman_id' => StatusPengiriman::idFor(StatusPengiriman::Dijadwalkan),
        ]);
    }
}
