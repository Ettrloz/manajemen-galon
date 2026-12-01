<?php

use App\Actions\Galon\AddStockMutation;
use App\Actions\Galon\AdvanceJadwalKirim;
use App\Actions\Galon\CreateJadwalKirim;
use App\Actions\Galon\RecordSale;
use App\Models\HargaGalon;
use App\Models\JadwalKirim;
use App\Models\MutasiStok;
use App\Models\Pelanggan;
use App\Models\StatusPengiriman;
use App\Models\User;
use Database\Seeders\StatusPengirimanSeeder;
use Illuminate\Validation\ValidationException;

beforeEach(function () {
    $this->seed(StatusPengirimanSeeder::class);
});

it('records a sale and decrements stock', function () {
    $this->travelTo('2026-11-25 09:00:00');

    $pencatat = User::factory()->admin()->create();
    $this->actingAs($pencatat);

    HargaGalon::factory()->active()->create(['harga' => 25000]);
    MutasiStok::factory()->create([
        'jumlah' => 20,
        'pencatat_id' => $pencatat->id,
    ]);

    $pelanggan = Pelanggan::factory()->create();

    $transaksi = app(RecordSale::class)->handle([
        'pelanggan_id' => $pelanggan->id,
        'jumlah_galon' => 3,
    ]);

    expect($transaksi->nomor)->toBe('TRX-20261125-001')
        ->and((float) $transaksi->total_harga)->toBe(75000.0)
        ->and(MutasiStok::stokSaatIni())->toBe(17);

    $this->assertDatabaseHas('transaksi', [
        'id' => $transaksi->id,
        'pelanggan_id' => $pelanggan->id,
        'jumlah_galon' => 3,
        'harga_satuan' => 25000,
        'total_harga' => 75000,
        'status' => 'selesai',
    ]);

    $this->assertDatabaseHas('mutasi_stok', [
        'jenis' => 'keluar',
        'jumlah' => 3,
        'pencatat_id' => $pencatat->id,
    ]);
});

it('rejects sales that cannot be fulfilled', function (int $jumlah, string $pesan) {
    $pencatat = User::factory()->admin()->create();
    $this->actingAs($pencatat);

    HargaGalon::factory()->active()->create(['harga' => 25000]);
    MutasiStok::factory()->create([
        'jumlah' => 5,
        'pencatat_id' => $pencatat->id,
    ]);

    $pelanggan = Pelanggan::factory()->create();

    expect(fn () => app(RecordSale::class)->handle([
        'pelanggan_id' => $pelanggan->id,
        'jumlah_galon' => $jumlah,
    ]))->toThrow(ValidationException::class, $pesan);

    expect(MutasiStok::stokSaatIni())->toBe(5);

    $this->assertDatabaseCount('transaksi', 0);
})->with([
    'zero quantity' => [0, 'Jumlah galon minimal 1 galon.'],
    'more than stock' => [6, 'Stok galon tidak cukup.'],
]);

it('records a stock mutation and increases stock', function () {
    $this->travelTo('2026-11-25 09:00:00');

    $pencatat = User::factory()->admin()->create();
    $this->actingAs($pencatat);

    $mutasi = app(AddStockMutation::class)->handle([
        'qty' => 5,
        'pemasok' => 'CV Tirta',
    ]);

    expect($mutasi->jumlah)->toBe(5)
        ->and(MutasiStok::stokSaatIni())->toBe(5);

    $this->assertDatabaseHas('mutasi_stok', [
        'id' => $mutasi->id,
        'jenis' => 'masuk',
        'jumlah' => 5,
        'keterangan' => 'CV Tirta',
        'pencatat_id' => $pencatat->id,
    ]);
});

it('rejects a stock mutation with zero quantity', function () {
    $pencatat = User::factory()->admin()->create();
    $this->actingAs($pencatat);

    expect(fn () => app(AddStockMutation::class)->handle(['qty' => 0]))
        ->toThrow(ValidationException::class, 'Jumlah masuk minimal 1 galon.');

    $this->assertDatabaseCount('mutasi_stok', 0);
});

it('creates a waiting delivery schedule', function () {
    $pencatat = User::factory()->admin()->create();
    $this->actingAs($pencatat);

    $pelanggan = Pelanggan::factory()->create();
    HargaGalon::factory()->active()->create(['harga' => 25000]);

    $jadwal = app(CreateJadwalKirim::class)->handle([
        'pelanggan_id' => $pelanggan->id,
        'tanggal_kirim' => '2026-11-26',
        'waktu_kirim' => '13:00',
        'jumlah_galon' => 3,
        'alamat_tujuan' => $pelanggan->alamat,
    ]);

    expect($jadwal->statusPengiriman->nama_status)->toBe(StatusPengiriman::Dijadwalkan);

    $this->assertDatabaseHas('jadwal_kirim', [
        'id' => $jadwal->id,
        'pelanggan_id' => $pelanggan->id,
        'jumlah_galon' => 3,
        'waktu_kirim' => '13:00',
        'alamat_tujuan' => $pelanggan->alamat,
    ]);
});

it('completes the delivery lifecycle and records a paid sale', function () {
    $this->travelTo('2026-11-25 09:00:00');

    $pencatat = User::factory()->admin()->create();
    $this->actingAs($pencatat);

    HargaGalon::factory()->active()->create(['harga' => 25000]);
    MutasiStok::factory()->create([
        'jumlah' => 20,
        'pencatat_id' => $pencatat->id,
    ]);

    $pelanggan = Pelanggan::factory()->create();
    $jadwal = JadwalKirim::factory()->create([
        'pelanggan_id' => $pelanggan->id,
        'jumlah_galon' => 4,
        'status_pengiriman_id' => StatusPengiriman::idFor(StatusPengiriman::Dijadwalkan),
    ]);

    $advance = app(AdvanceJadwalKirim::class);

    $diantar = $advance->handle($jadwal, StatusPengiriman::SedangDiantar);
    $selesai = $advance->handle($diantar, StatusPengiriman::Selesai);

    expect($selesai->statusPengiriman->nama_status)->toBe(StatusPengiriman::Selesai)
        ->and(MutasiStok::stokSaatIni())->toBe(16);

    $this->assertDatabaseHas('transaksi', [
        'pelanggan_id' => $pelanggan->id,
        'jumlah_galon' => 4,
        'harga_satuan' => 25000,
        'total_harga' => 100000,
        'status' => 'selesai',
    ]);
});

it('rejects an invalid delivery schedule transition', function () {
    $pencatat = User::factory()->admin()->create();
    $this->actingAs($pencatat);

    $jadwal = JadwalKirim::factory()->create([
        'status_pengiriman_id' => StatusPengiriman::idFor(StatusPengiriman::Selesai),
    ]);

    expect(fn () => app(AdvanceJadwalKirim::class)->handle($jadwal, StatusPengiriman::SedangDiantar))
        ->toThrow(ValidationException::class, 'Transisi status tidak valid.');

    expect($jadwal->fresh()->statusPengiriman->nama_status)->toBe(StatusPengiriman::Selesai);
});

it('rejects delivery confirmation when stock is insufficient', function () {
    $pencatat = User::factory()->admin()->create();
    $this->actingAs($pencatat);

    MutasiStok::factory()->create([
        'jumlah' => 2,
        'pencatat_id' => $pencatat->id,
    ]);

    $jadwal = JadwalKirim::factory()->create([
        'jumlah_galon' => 4,
        'status_pengiriman_id' => StatusPengiriman::idFor(StatusPengiriman::Dijadwalkan),
    ]);

    expect(fn () => app(AdvanceJadwalKirim::class)->handle($jadwal, StatusPengiriman::Dijadwalkan))
        ->toThrow(ValidationException::class, 'Transisi status tidak valid.');
});
