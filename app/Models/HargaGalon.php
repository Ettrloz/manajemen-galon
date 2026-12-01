<?php

namespace App\Models;

use Database\Factories\HargaGalonFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property string $harga
 * @property string $tanggal_berlaku
 * @property bool $is_active
 */
#[Fillable(['harga', 'tanggal_berlaku', 'keterangan', 'is_active'])]
class HargaGalon extends Model
{
    /** @use HasFactory<HargaGalonFactory> */
    use HasFactory;

    protected $table = 'harga_galon';

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'harga' => 'decimal:2',
            'tanggal_berlaku' => 'date',
            'is_active' => 'boolean',
        ];
    }

    /** @return Builder<self> */
    public static function active(): Builder
    {
        return static::where('is_active', true)->latest('tanggal_berlaku');
    }

    /**
     * @param  Builder<self>  $query
     * @return Builder<self>
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true)->latest('tanggal_berlaku');
    }
}
