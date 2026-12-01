<?php

namespace App\Actions\Galon;

use App\Models\HargaGalon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

final class SetProductPrice
{
    public function handle(int $harga): HargaGalon
    {
        if ($harga < 0) {
            throw ValidationException::withMessages(['harga' => 'Harga tidak boleh negatif.']);
        }

        DB::transaction(function () use ($harga): void {
            HargaGalon::query()->update(['is_active' => false]);

            HargaGalon::create([
                'harga' => $harga,
                'tanggal_berlaku' => now()->toDateString(),
                'keterangan' => null,
                'is_active' => true,
            ]);
        });

        return HargaGalon::active()->firstOrFail();
    }
}
