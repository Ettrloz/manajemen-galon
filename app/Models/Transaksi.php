<?php

namespace App\Models;

use App\Enums\TransaksiStatus;
use Carbon\CarbonInterface;
use Database\Factories\TransaksiFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property int $pelanggan_id
 * @property CarbonInterface|null $tanggal
 * @property int $jumlah_galon
 * @property string $harga_satuan
 * @property string $total_harga
 * @property TransaksiStatus $status
 * @property string|null $waktu_kirim
 * @property-read string $nomor
 */
#[Fillable(['pelanggan_id', 'tanggal', 'jumlah_galon', 'harga_satuan', 'total_harga', 'status', 'waktu_kirim'])]
class Transaksi extends Model
{
    /** @use HasFactory<TransaksiFactory> */
    use HasFactory;

    protected $table = 'transaksi';

    /** @var list<string> */
    protected $appends = ['nomor'];

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'tanggal' => 'date',
            'jumlah_galon' => 'integer',
            'harga_satuan' => 'decimal:2',
            'total_harga' => 'decimal:2',
            'status' => TransaksiStatus::class,
            'waktu_kirim' => 'string',
        ];
    }

    /** @return BelongsTo<Pelanggan, $this> */
    public function pelanggan(): BelongsTo
    {
        return $this->belongsTo(Pelanggan::class);
    }

    /**
     * @return Attribute<non-falsy-string, never>
     */
    protected function nomor(): Attribute
    {
        return Attribute::get(function (): string {
            $tanggal = $this->tanggal?->format('Ymd') ?? now()->format('Ymd');

            return 'TRX-'.$tanggal.'-'.str_pad((string) $this->id, 3, '0', STR_PAD_LEFT);
        });
    }
}
