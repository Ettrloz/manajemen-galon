<?php

namespace App\Models;

use Database\Factories\StatusPengirimanFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property int $id
 * @property string $nama_status
 */
#[Fillable(['nama_status'])]
class StatusPengiriman extends Model
{
    /** @use HasFactory<StatusPengirimanFactory> */
    use HasFactory;

    public const Dijadwalkan = 'Dijadwalkan';

    public const SedangDiantar = 'Sedang Diantar';

    public const Selesai = 'Selesai';

    public const Dibatalkan = 'Dibatalkan';

    protected $table = 'status_pengiriman';

    public $timestamps = true;

    /** @return HasMany<JadwalKirim, $this> */
    public function jadwalKirim(): HasMany
    {
        return $this->hasMany(JadwalKirim::class, 'status_pengiriman_id');
    }

    public static function idFor(string $namaStatus): int
    {
        return (int) static::where('nama_status', $namaStatus)->firstOrFail()->id;
    }

    /** @return array<int, string> */
    public static function options(): array
    {
        return [
            self::Dijadwalkan,
            self::SedangDiantar,
            self::Selesai,
            self::Dibatalkan,
        ];
    }
}
