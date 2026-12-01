<?php

namespace App\Models;

use Database\Factories\JadwalKirimFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property int $pelanggan_id
 * @property string $tanggal_kirim
 * @property string $waktu_kirim
 * @property int $jumlah_galon
 * @property string|null $alamat_tujuan
 * @property int $status_pengiriman_id
 */
#[Fillable(['pelanggan_id', 'tanggal_kirim', 'waktu_kirim', 'jumlah_galon', 'alamat_tujuan', 'status_pengiriman_id'])]
class JadwalKirim extends Model
{
    /** @use HasFactory<JadwalKirimFactory> */
    use HasFactory;

    protected $table = 'jadwal_kirim';

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'tanggal_kirim' => 'date',
            'waktu_kirim' => 'string',
            'jumlah_galon' => 'integer',
        ];
    }

    /** @return BelongsTo<Pelanggan, $this> */
    public function pelanggan(): BelongsTo
    {
        return $this->belongsTo(Pelanggan::class);
    }

    /** @return BelongsTo<StatusPengiriman, $this> */
    public function statusPengiriman(): BelongsTo
    {
        return $this->belongsTo(StatusPengiriman::class, 'status_pengiriman_id');
    }

    /**
     * @param  Builder<self>  $query
     * @return Builder<self>
     */
    #[Scope]
    protected function dijadwalkan(Builder $query): Builder
    {
        return $query->whereHas('statusPengiriman', fn (Builder $status) => $status->where('nama_status', StatusPengiriman::Dijadwalkan));
    }

    /**
     * @param  Builder<self>  $query
     * @return Builder<self>
     */
    #[Scope]
    protected function sedangDiantar(Builder $query): Builder
    {
        return $query->whereHas('statusPengiriman', fn (Builder $status) => $status->where('nama_status', StatusPengiriman::SedangDiantar));
    }

    /**
     * @param  Builder<self>  $query
     * @return Builder<self>
     */
    #[Scope]
    protected function selesai(Builder $query): Builder
    {
        return $query->whereHas('statusPengiriman', fn (Builder $status) => $status->where('nama_status', StatusPengiriman::Selesai));
    }

    /**
     * @param  Builder<self>  $query
     * @return Builder<self>
     */
    #[Scope]
    protected function dibatalkan(Builder $query): Builder
    {
        return $query->whereHas('statusPengiriman', fn (Builder $status) => $status->where('nama_status', StatusPengiriman::Dibatalkan));
    }

    /**
     * @param  Builder<self>  $query
     * @return Builder<self>
     */
    #[Scope]
    protected function aktif(Builder $query): Builder
    {
        return $query->whereHas('statusPengiriman', fn (Builder $status) => $status->whereIn('nama_status', [
            StatusPengiriman::Dijadwalkan,
            StatusPengiriman::SedangDiantar,
        ]));
    }
}
