<?php

namespace App\Services;

use App\Models\MutasiStok;
use App\Models\Pelanggan;
use App\Models\Transaksi;
use Carbon\Carbon;
use Illuminate\Support\Collection;

final class ReportService
{
    /** @return array{start: Carbon, end: Carbon, days: int} */
    public function period(int $days): array
    {
        return [
            'start' => Carbon::today()->subDays($days - 1)->startOfDay(),
            'end' => Carbon::today()->endOfDay(),
            'days' => $days,
        ];
    }

    /** @return array<string, mixed> */
    public function sales(int $days): array
    {
        ['start' => $start, 'end' => $end] = $this->period($days);

        $transactions = Transaksi::whereBetween('tanggal', [$start, $end])
            ->where('status', 'selesai')
            ->get();

        $series = collect(range(0, $days - 1))->map(fn (int $offset) => [
            'date' => $start->copy()->addDays($offset),
            'galon' => 0,
            'omzet' => 0,
            'transaksi' => 0,
        ])->keyBy(fn (array $day) => $day['date']->toDateString());

        foreach ($transactions as $transaction) {
            $key = $transaction->tanggal->toDateString();
            $day = $series->get($key);

            if ($day === null) {
                continue;
            }

            $day['galon'] += (int) $transaction->jumlah_galon;
            $day['omzet'] += (float) $transaction->total_harga;
            $day['transaksi'] += 1;
        }

        $totalGalon = (int) $transactions->sum('jumlah_galon');
        $totalOmzet = (float) $transactions->sum('total_harga');

        $weekly = $series->values()->chunk(7)->map(fn (Collection $week, int $index) => [
            'periode' => 'Minggu '.($index + 1),
            'transaksi' => (int) $week->sum('transaksi'),
            'galon' => (int) $week->sum('galon'),
            'omzet' => (float) $week->sum('omzet'),
        ])->all();

        return [
            'start' => $start,
            'end' => $end,
            'series' => $series->values()->all(),
            'weekly' => $weekly,
            'total_galon' => $totalGalon,
            'total_transaksi' => $transactions->count(),
            'total_omzet' => $totalOmzet,
            'rata_galon' => (int) round($totalGalon / $days),
            'rata_transaksi' => (int) round($transactions->count() / $days),
        ];
    }

    /** @return array<string, mixed> */
    public function stock(int $days): array
    {
        ['start' => $start, 'end' => $end] = $this->period($days);

        $masuk = (int) MutasiStok::whereBetween('tanggal', [$start, $end])->masuk()->sum('jumlah');
        $keluar = (int) MutasiStok::whereBetween('tanggal', [$start, $end])->keluar()->sum('jumlah');

        return [
            'rows' => [[
                'nama' => 'Galon',
                'awal' => 0,
                'masuk' => $masuk,
                'keluar' => $keluar,
                'akhir' => MutasiStok::stokSaatIni(),
            ]],
            'total_masuk' => (int) MutasiStok::masuk()->sum('jumlah'),
            'total_keluar' => (int) MutasiStok::keluar()->sum('jumlah'),
            'total_akhir' => MutasiStok::stokSaatIni(),
        ];
    }

    /** @return array<string, mixed> */
    public function customers(): array
    {
        $customers = Pelanggan::withCount('transaksi')
            ->withSum('transaksi', 'total_harga')
            ->get();

        $teratas = $customers
            ->sortByDesc(fn (Pelanggan $pelanggan) => $pelanggan->totalTransaksi())
            ->take(5)
            ->map(fn (Pelanggan $pelanggan): array => [
                'customer' => $pelanggan,
                'galon' => $pelanggan->totalGallon(),
                'transaksi' => $pelanggan->totalTransaksi(),
            ])
            ->all();

        return [
            'total' => $customers->count(),
            'teratas' => $teratas,
        ];
    }
}
