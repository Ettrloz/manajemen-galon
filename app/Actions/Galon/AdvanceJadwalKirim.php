<?php

namespace App\Actions\Galon;

use App\Enums\MutasiJenis;
use App\Enums\TransaksiStatus;
use App\Models\HargaGalon;
use App\Models\JadwalKirim;
use App\Models\MutasiStok;
use App\Models\StatusPengiriman;
use App\Models\Transaksi;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

final class AdvanceJadwalKirim
{
    /** @return array<int, string> */
    public static function allowedNext(string $status): array
    {
        return match ($status) {
            StatusPengiriman::Dijadwalkan => [StatusPengiriman::SedangDiantar, StatusPengiriman::Dibatalkan],
            StatusPengiriman::SedangDiantar => [StatusPengiriman::Selesai],
            default => [],
        };
    }

    public function handle(JadwalKirim $jadwal, string $target): JadwalKirim
    {
        $current = $jadwal->statusPengiriman->nama_status;
        $namaTarget = in_array($target, StatusPengiriman::options(), true) ? $target : StatusPengiriman::Dijadwalkan;

        if (! in_array($namaTarget, self::allowedNext($current), true)) {
            throw ValidationException::withMessages(['status' => 'Transisi status tidak valid.']);
        }

        DB::transaction(function () use ($jadwal, $namaTarget): void {
            if ($namaTarget === StatusPengiriman::Selesai) {
                MutasiStok::create([
                    'tanggal' => now()->toDateString(),
                    'jenis' => MutasiJenis::Keluar,
                    'jumlah' => $jadwal->jumlah_galon,
                    'keterangan' => 'Pengiriman jadwal #'.$jadwal->id,
                    'pencatat_id' => auth()->id(),
                ]);

                $hargaSatuan = (float) HargaGalon::active()->firstOrFail()->harga;

                Transaksi::create([
                    'pelanggan_id' => $jadwal->pelanggan_id,
                    'tanggal' => now()->toDateString(),
                    'jumlah_galon' => $jadwal->jumlah_galon,
                    'harga_satuan' => $hargaSatuan,
                    'total_harga' => round($jadwal->jumlah_galon * $hargaSatuan, 2),
                    'status' => TransaksiStatus::Selesai,
                ]);
            }

            $jadwal->forceFill([
                'status_pengiriman_id' => StatusPengiriman::idFor($namaTarget),
            ])->save();
        });

        return $jadwal->refresh();
    }
}
