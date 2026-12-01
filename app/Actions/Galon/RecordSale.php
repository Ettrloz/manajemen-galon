<?php

namespace App\Actions\Galon;

use App\Enums\MutasiJenis;
use App\Enums\TransaksiStatus;
use App\Models\HargaGalon;
use App\Models\MutasiStok;
use App\Models\Pelanggan;
use App\Models\Transaksi;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

final class RecordSale
{
    /**
     * @param  array{pelanggan_id: int, jumlah_galon: int, tanggal?: string, waktu_kirim?: string}  $data
     */
    public function handle(array $data): Transaksi
    {
        $jumlahGalon = (int) $data['jumlah_galon'];

        if ($jumlahGalon < 1) {
            throw ValidationException::withMessages(['jumlah_galon' => 'Jumlah galon minimal 1 galon.']);
        }

        $pelanggan = Pelanggan::findOrFail((int) $data['pelanggan_id']);
        $hargaGalon = HargaGalon::active()->firstOrFail();

        if (MutasiStok::stokSaatIni() < $jumlahGalon) {
            throw ValidationException::withMessages(['jumlah_galon' => 'Stok galon tidak cukup.']);
        }

        $hargaSatuan = (float) $hargaGalon->harga;

        return DB::transaction(function () use ($pelanggan, $jumlahGalon, $hargaSatuan, $data): Transaksi {
            $tanggal = $data['tanggal'] ?? now()->toDateString();

            $transaksi = Transaksi::create([
                'pelanggan_id' => $pelanggan->id,
                'tanggal' => $tanggal,
                'jumlah_galon' => $jumlahGalon,
                'harga_satuan' => $hargaSatuan,
                'total_harga' => round($jumlahGalon * $hargaSatuan, 2),
                'status' => TransaksiStatus::Selesai,
                'waktu_kirim' => $data['waktu_kirim'] ?? null,
            ]);

            MutasiStok::create([
                'tanggal' => $tanggal,
                'jenis' => MutasiJenis::Keluar,
                'jumlah' => $jumlahGalon,
                'keterangan' => 'Penjualan transaksi #'.$transaksi->id.' ke pelanggan '.$pelanggan->nama,
                'pencatat_id' => auth()->id(),
            ]);

            return $transaksi;
        });
    }
}
