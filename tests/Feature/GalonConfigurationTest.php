<?php

use App\Actions\Galon\RecordSale;
use App\Actions\Galon\SetProductPrice;
use App\Models\HargaGalon;
use App\Models\MutasiStok;
use App\Models\Pelanggan;
use App\Models\Transaksi;
use App\Models\User;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\ValidationException;

it('seeds canonical master data without retired configuration tables', function () {
    $this->seed();

    expect((float) HargaGalon::active()->value('harga'))->toBe(25000.0)
        ->and(User::where('email', 'budi@depotgalon.id')->value('email'))->toBe('budi@depotgalon.id')
        ->and(Pelanggan::count())->toBe(3)
        ->and(Transaksi::count())->toBe(5)
        ->and(MutasiStok::stokSaatIni())->toBe(88);

    expect(Schema::hasTable('delivery_windows'))->toBeFalse()
        ->and(Schema::hasTable('loyalty_tiers'))->toBeFalse()
        ->and(Schema::hasTable('transaction_types'))->toBeFalse()
        ->and(Schema::hasTable('user_notifications'))->toBeFalse()
        ->and(Schema::hasTable('offers'))->toBeFalse();

    expect(Schema::hasColumn('users', 'username'))->toBeFalse()
        ->and(Schema::hasColumn('pelanggan', 'status_loyalitas'))->toBeFalse()
        ->and(Schema::hasColumn('transaksi', 'tanggal_transaksi'))->toBeFalse();
});

it('prices a sale from the active galon price', function () {
    $pencatat = User::factory()->admin()->create();
    $this->actingAs($pencatat);

    HargaGalon::factory()->active()->create(['harga' => 32000]);
    MutasiStok::factory()->create([
        'jumlah' => 20,
        'pencatat_id' => $pencatat->id,
    ]);

    $pelanggan = Pelanggan::factory()->create();

    $transaksi = app(RecordSale::class)->handle([
        'pelanggan_id' => $pelanggan->id,
        'jumlah_galon' => 2,
    ]);

    expect((float) $transaksi->harga_satuan)->toBe(32000.0)
        ->and((float) $transaksi->total_harga)->toBe(64000.0);

    $this->assertDatabaseHas('transaksi', [
        'id' => $transaksi->id,
        'harga_satuan' => 32000,
        'total_harga' => 64000,
    ]);
});

it('keeps only one active galon price when the price is changed', function () {
    $old = HargaGalon::factory()->active()->create(['harga' => 25000]);

    $new = app(SetProductPrice::class)->handle(27000);

    expect($new->id)->not->toBe($old->id)
        ->and((int) $new->harga)->toBe(27000)
        ->and(HargaGalon::where('is_active', true)->count())->toBe(1);

    $this->assertDatabaseHas('harga_galon', ['id' => $old->id, 'is_active' => false]);
});

it('rejects a negative galon price', function () {
    expect(fn () => app(SetProductPrice::class)->handle(-1))
        ->toThrow(ValidationException::class, 'Harga tidak boleh negatif.');
});

it('renders the appearance control on the owner dashboard', function () {
    $this->actingAs(User::factory()->admin()->create());

    $this->get(route('owner.dashboard'))
        ->assertOk()
        ->assertSee('Preferred color scheme')
        ->assertSee('Gelap');
});
