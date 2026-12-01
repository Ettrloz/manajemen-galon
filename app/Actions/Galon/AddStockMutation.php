<?php

namespace App\Actions\Galon;

use App\Enums\MutasiJenis;
use App\Models\MutasiStok;
use Illuminate\Validation\ValidationException;

final class AddStockMutation
{
    /**
     * @param  array{qty: int, pemasok?: string|null}  $data
     */
    public function handle(array $data): MutasiStok
    {
        $qty = (int) $data['qty'];

        if ($qty < 1) {
            throw ValidationException::withMessages(['qty' => 'Jumlah masuk minimal 1 galon.']);
        }

        return MutasiStok::create([
            'tanggal' => now()->toDateString(),
            'jenis' => MutasiJenis::Masuk,
            'jumlah' => $qty,
            'keterangan' => $data['pemasok'] ?? 'Restock galon',
            'pencatat_id' => auth()->id(),
        ]);
    }
}
