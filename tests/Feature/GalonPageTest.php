<?php

use App\Models\HargaGalon;
use App\Models\JadwalKirim;
use App\Models\MutasiStok;
use App\Models\Pelanggan;
use App\Models\StatusPengiriman;
use App\Models\User;
use Database\Seeders\StatusPengirimanSeeder;
use Illuminate\Support\Carbon;
use Livewire\Livewire;

beforeEach(function () {
    $this->seed(StatusPengirimanSeeder::class);

    $this->admin = User::factory()->admin()->create();
});

it('redirects guests to the login page', function (string $routeName) {
    $this->get(route($routeName))
        ->assertRedirectToRoute('login');
})->with([
    'owner dashboard' => 'owner.dashboard',
    'owner stok masuk' => 'owner.stok-masuk',
    'owner transaksi' => 'owner.transaksi',
    'owner pelanggan' => 'owner.pelanggan',
    'owner jadwal kirim' => 'owner.jadwal-kirim',
]);

it('renders every owner page', function (string $routeName) {
    $this->actingAs($this->admin);

    $this->get(route($routeName))->assertOk();
})->with([
    'dashboard' => 'owner.dashboard',
    'stock' => 'owner.stok-masuk',
    'transactions' => 'owner.transaksi',
    'customers' => 'owner.pelanggan',
    'delivery schedules' => 'owner.jadwal-kirim',
]);

it('shows the navbar clock in the application timezone', function () {
    $this->travelTo(Carbon::parse('2026-11-30 00:05:00', 'UTC'));

    $this->actingAs($this->admin)
        ->get(route('owner.dashboard'))
        ->assertOk()
        ->assertSee('30 Nov 2026, 07:05')
        ->assertSee('data-timezone="Asia/Jakarta"', false);
});

it('adds stock from the stock entry page', function () {
    $this->actingAs($this->admin);

    MutasiStok::factory()->create([
        'jumlah' => 20,
        'pencatat_id' => $this->admin->id,
    ]);

    Livewire::test('pages::owner.stok-masuk')
        ->set('qty', 5)
        ->set('keterangan', 'CV Tirta')
        ->call('tambahStok')
        ->assertHasNoErrors()
        ->assertSet('showCreateModal', false);

    expect(MutasiStok::stokSaatIni())->toBe(25);

    $this->assertDatabaseHas('mutasi_stok', [
        'jenis' => 'masuk',
        'jumlah' => 5,
        'keterangan' => 'CV Tirta',
        'pencatat_id' => $this->admin->id,
    ]);
});

it('records a sale from the transaction page', function () {
    $this->actingAs($this->admin);

    $pelanggan = Pelanggan::factory()->create();
    $hargaGalon = HargaGalon::factory()->active()->create(['harga' => 25000]);
    MutasiStok::factory()->create([
        'jumlah' => 20,
        'pencatat_id' => $this->admin->id,
    ]);

    Livewire::test('pages::owner.transaksi')
        ->set('pelanggan_id', $pelanggan->id)
        ->set('jumlah_galon', 3)
        ->set('tanggal', now()->toDateString())
        ->set('waktu_kirim', '14:00')
        ->call('simpan')
        ->assertHasNoErrors()
        ->assertSet('showCreateModal', false);

    expect(MutasiStok::stokSaatIni())->toBe(17);

    $this->assertDatabaseHas('transaksi', [
        'pelanggan_id' => $pelanggan->id,
        'jumlah_galon' => 3,
        'total_harga' => 75000,
        'waktu_kirim' => '14:00',
    ]);
});

it('records a sale from the dashboard modal', function () {
    $this->actingAs($this->admin);

    $pelanggan = Pelanggan::factory()->create();
    $hargaGalon = HargaGalon::factory()->active()->create(['harga' => 25000]);
    MutasiStok::factory()->create([
        'jumlah' => 20,
        'pencatat_id' => $this->admin->id,
    ]);

    Livewire::test('pages::owner.dashboard')
        ->set('showCreateModal', true)
        ->set('pelanggan_id', $pelanggan->id)
        ->set('jumlah_galon', 2)
        ->set('tanggal', now()->toDateString())
        ->set('waktu_kirim', '09:30')
        ->call('simpan')
        ->assertHasNoErrors()
        ->assertSet('showCreateModal', false);

    $this->assertDatabaseHas('transaksi', [
        'pelanggan_id' => $pelanggan->id,
        'jumlah_galon' => 2,
        'total_harga' => 50000,
        'waktu_kirim' => '09:30',
    ]);
});

it('creates a delivery schedule from the owner page', function () {
    $this->actingAs($this->admin);

    $pelanggan = Pelanggan::factory()->create();

    HargaGalon::factory()->active()->create(['harga' => 25000]);

    Livewire::test('pages::owner.jadwal-kirim')
        ->set('pelanggan_id', $pelanggan->id)
        ->set('tanggal_kirim', now()->addDay()->toDateString())
        ->set('waktu_kirim', '13:00')
        ->set('jumlah_galon', 3)
        ->set('alamat_tujuan', $pelanggan->alamat)
        ->call('simpan')
        ->assertHasNoErrors()
        ->assertSet('showCreateModal', false);

    $this->assertDatabaseHas('jadwal_kirim', [
        'pelanggan_id' => $pelanggan->id,
        'jumlah_galon' => 3,
        'waktu_kirim' => '13:00',
    ]);
});

it('advances a delivery schedule from the owner page', function () {
    $this->actingAs($this->admin);

    $jadwal = JadwalKirim::factory()->create([
        'status_pengiriman_id' => StatusPengiriman::idFor(StatusPengiriman::Dijadwalkan),
    ]);

    Livewire::test('pages::owner.jadwal-kirim')
        ->call('ubahStatus', $jadwal->id, StatusPengiriman::SedangDiantar);

    expect($jadwal->fresh()->statusPengiriman->nama_status)->toBe(StatusPengiriman::SedangDiantar);
});

it('adds a customer from the owner customers page', function () {
    $this->actingAs($this->admin);

    Livewire::test('pages::owner.pelanggan')
        ->set('nama', 'Joko Susilo')
        ->set('whatsapp', '081299998888')
        ->set('alamat', 'Jl. Baru No. 1')
        ->call('simpan')
        ->assertHasNoErrors()
        ->assertSet('showCreateModal', false);

    $this->assertDatabaseHas('pelanggan', [
        'nama' => 'Joko Susilo',
        'whatsapp' => '081299998888',
        'alamat' => 'Jl. Baru No. 1',
    ]);
});
