<?php

namespace App\Models;

use App\Enums\MutasiJenis;
use Database\Factories\MutasiStokFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property string $tanggal
 * @property MutasiJenis $jenis
 * @property int $jumlah
 * @property string|null $keterangan
 * @property int $pencatat_id
 */
#[Fillable(['tanggal', 'jenis', 'jumlah', 'keterangan', 'pencatat_id'])]
class MutasiStok extends Model
{
    /** @use HasFactory<MutasiStokFactory> */
    use HasFactory;

    protected $table = 'mutasi_stok';

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'tanggal' => 'date',
            'jenis' => MutasiJenis::class,
            'jumlah' => 'integer',
            'keterangan' => 'string',
        ];
    }

    /** @return BelongsTo<User, $this> */
    public function pencatat(): BelongsTo
    {
        return $this->belongsTo(User::class, 'pencatat_id');
    }

    /**
     * @param  Builder<self>  $query
     * @return Builder<self>
     */
    #[Scope]
    protected function masuk(Builder $query): Builder
    {
        return $query->where('jenis', MutasiJenis::Masuk);
    }

    /**
     * @param  Builder<self>  $query
     * @return Builder<self>
     */
    #[Scope]
    protected function keluar(Builder $query): Builder
    {
        return $query->where('jenis', MutasiJenis::Keluar);
    }

    public static function stokSaatIni(): int
    {
        return (int) static::query()->masuk()->sum('jumlah') - (int) static::query()->keluar()->sum('jumlah');
    }
}
