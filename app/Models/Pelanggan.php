<?php

namespace App\Models;

use Database\Factories\PelangganFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property int $id
 * @property string $nama
 * @property string $whatsapp
 * @property string $alamat
 * @property string|null $catatan
 */
#[Fillable(['nama', 'whatsapp', 'alamat', 'catatan'])]
class Pelanggan extends Model
{
    /** @use HasFactory<PelangganFactory> */
    use HasFactory;

    protected $table = 'pelanggan';

    /** @return HasMany<Transaksi, $this> */
    public function transaksi(): HasMany
    {
        return $this->hasMany(Transaksi::class, 'pelanggan_id');
    }

    /** @return HasMany<JadwalKirim, $this> */
    public function jadwalKirim(): HasMany
    {
        return $this->hasMany(JadwalKirim::class, 'pelanggan_id');
    }

    public function totalGallon(): int
    {
        return (int) $this->transaksi()->where('status', 'selesai')->sum('jumlah_galon');
    }

    public function totalTransaksi(): int
    {
        return (int) $this->transaksi()->where('status', 'selesai')->count();
    }
}
