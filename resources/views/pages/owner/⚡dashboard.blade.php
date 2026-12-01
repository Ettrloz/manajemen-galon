<?php

use App\Actions\Galon\RecordSale;
use App\Models\HargaGalon;
use App\Models\JadwalKirim;
use App\Models\MutasiStok;
use App\Models\Pelanggan;
use App\Services\ReportService;
use App\Support\Format;
use Flux\Flux;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Validate;
use Livewire\Component;

new #[Layout('layouts::owner')] #[Title('Dashboard')] class extends Component
{
    public string $searchPelanggan = '';
    public bool $showCreateModal = false;
    public bool $showCreatePelangganModal = false;

    #[Validate('nullable|exists:pelanggan,id', onUpdate: false)]
    public ?int $pelanggan_id = null;

    #[Validate('required|integer|min:1', onUpdate: false)]
    public int $jumlah_galon = 1;

    #[Validate('required|date', onUpdate: false)]
    public string $tanggal = '';

    #[Validate('nullable|date_format:H:i', onUpdate: false)]
    public string $waktu_kirim = '';

    #[Validate('required|string|max:100', onUpdate: false)]
    public string $pelanggan_nama = '';

    #[Validate('required|string|max:50', onUpdate: false)]
    public string $pelanggan_whatsapp = '';

    #[Validate('nullable|string|max:500', onUpdate: false)]
    public string $pelanggan_alamat = '';

    public function mount(): void
    {
        $this->tanggal = now()->toDateString();
    }

    /** @return array<string, mixed> */
    #[Computed]
    public function ringkasan(): array
    {
        $report = app(ReportService::class);

        return [
            'penjualan' => $report->sales(30),
            'stok' => $report->stock(30),
        ];
    }

    /** @return array<int, array<string, mixed>> */
    #[Computed]
    public function cariPelanggan(): array
    {
        $term = '%'.$this->searchPelanggan.'%';

        return Pelanggan::query()
            ->when($this->searchPelanggan !== '', fn ($query) => $query
                ->where('nama', 'like', $term)
                ->orWhere('whatsapp', 'like', $term))
            ->orderBy('id')
            ->limit(8)
            ->get()
            ->map(fn (Pelanggan $item): array => [
                'id' => $item->id,
                'nama' => $item->nama,
                'wa' => $item->whatsapp,
                'wa_url' => Format::whatsapp($item->whatsapp),
                'alamat' => $item->alamat,
            ])
            ->all();
    }

    /** @return array<int, Pelanggan> */
    #[Computed]
    public function daftarPelanggan(): array
    {
        return Pelanggan::orderBy('id')->get()->all();
    }

    /** @return array{harga: float, sisa_stok: int} */
    #[Computed]
    public function detailForm(): array
    {
        return [
            'harga' => (float) (HargaGalon::active()->value('harga') ?? 0),
            'sisa_stok' => MutasiStok::stokSaatIni(),
        ];
    }

    /** @return array<int, array<string, mixed>> */
    #[Computed]
    public function pelanggan(): array
    {
        return app(ReportService::class)->customers();
    }

    /** @return array<int, array<string, mixed>> */
    #[Computed]
    public function pesananAktif(): array
    {
        return JadwalKirim::aktif()
            ->with('pelanggan', 'statusPengiriman')
            ->orderBy('tanggal_kirim')
            ->limit(5)
            ->get()
            ->map(fn (JadwalKirim $jadwal): array => [
                'id' => $jadwal->id,
                'nama' => $jadwal->pelanggan->nama,
                'jumlah_galon' => $jadwal->jumlah_galon,
                'tanggal_kirim' => $jadwal->tanggal_kirim->format('d M Y'),
                'status' => $jadwal->statusPengiriman?->nama_status ?? '-',
            ])
            ->all();
    }

    /** @return string */
    #[Computed]
    public function sapaan(): string
    {
        $salam = Format::salam();
        // Capitalize first letter of time part: "Selamat pagi" -> "Selamat Pagi"
        $parts = explode(' ', $salam);
        $parts[1] = ucfirst($parts[1]);
        $salam = implode(' ', $parts);

        return $salam.', '.auth()->user()->nama.' 👋';
    }

    public function simpan(RecordSale $action): void
    {
        $validated = $this->validate([
            'pelanggan_id' => 'required|exists:pelanggan,id',
            'jumlah_galon' => 'required|integer|min:1',
            'tanggal' => 'required|date',
            'waktu_kirim' => 'nullable|date_format:H:i',
        ]);

        $action->handle([
            'pelanggan_id' => $validated['pelanggan_id'],
            'jumlah_galon' => $validated['jumlah_galon'],
            'tanggal' => $validated['tanggal'],
            'waktu_kirim' => $validated['waktu_kirim'] ?? null,
        ]);

        $this->reset('jumlah_galon');
        $this->jumlah_galon = 1;
        $this->pelanggan_id = null;
        $this->showCreateModal = false;

        Flux::toast(variant: 'success', text: 'Transaksi berhasil disimpan.');
    }

    public function buatPelanggan(): void
    {
        $validated = $this->validate([
            'pelanggan_nama' => 'required|string|max:100',
            'pelanggan_whatsapp' => 'required|string|max:50|unique:pelanggan,whatsapp',
            'pelanggan_alamat' => 'nullable|string|max:500',
        ]);

        $pelanggan = Pelanggan::create([
            'nama' => $validated['pelanggan_nama'],
            'whatsapp' => $validated['pelanggan_whatsapp'],
            'alamat' => $validated['pelanggan_alamat'],
            'catatan' => null,
        ]);

        $this->pelanggan_id = $pelanggan->id;
        $this->reset('pelanggan_nama', 'pelanggan_whatsapp', 'pelanggan_alamat');
        $this->showCreatePelangganModal = false;

        Flux::toast(variant: 'success', text: 'Pelanggan berhasil ditambahkan.');
    }

    public function resetForm(): void
    {
        $this->reset('pelanggan_id', 'jumlah_galon', 'tanggal', 'waktu_kirim');
        $this->jumlah_galon = 1;
        $this->tanggal = now()->toDateString();
        $this->waktu_kirim = '';
    }
}; ?>

<div class="w-full space-y-6">
    <x-page-heading :title="$this->sapaan()" description="Ringkasan penjualan, stok, dan jadwal pengiriman galon.">
        <x-slot name="action">
            <flux:button icon="plus" variant="primary" wire:click="$set('showCreateModal', true)">Transaksi Baru</flux:button>
        </x-slot>
    </x-page-heading>

    <section class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
        <flux:card>
            <p class="text-xs font-medium uppercase tracking-wider text-slate-500">Omzet 30 Hari</p>
            <p class="mt-2 text-2xl font-bold text-slate-900 dark:text-slate-100">{{ Format::rupiah((int) ($this->ringkasan()['penjualan']['total_omzet'] ?? 0)) }}</p>
            <p class="mt-1 text-xs text-slate-500">{{ $this->ringkasan()['penjualan']['total_transaksi'] }} transaksi</p>
        </flux:card>

        <flux:card>
            <p class="text-xs font-medium uppercase tracking-wider text-slate-500">Galon Terjual</p>
            <p class="mt-2 text-2xl font-bold text-slate-900 dark:text-slate-100">{{ $this->ringkasan()['penjualan']['total_galon'] }}</p>
            <p class="mt-1 text-xs text-slate-500">Rata-rata {{ $this->ringkasan()['penjualan']['rata_galon'] }} galon/hari</p>
        </flux:card>

        <flux:card>
            <p class="text-xs font-medium uppercase tracking-wider text-slate-500">Stok Saat Ini</p>
            <p class="mt-2 text-2xl font-bold text-slate-900 dark:text-slate-100">{{ $this->ringkasan()['stok']['total_akhir'] }} galon</p>
            <p class="mt-1 text-xs text-slate-500">Masuk {{ $this->ringkasan()['stok']['total_masuk'] }} · keluar {{ $this->ringkasan()['stok']['total_keluar'] }}</p>
        </flux:card>
    </section>

    <flux:card>
        <div class="mb-4 flex items-center justify-between gap-3">
            <flux:heading size="lg">Cari Pelanggan</flux:heading>
            <flux:button size="sm" variant="outline" wire:click="$set('showCreatePelangganModal', true)">
                Tambah Pelanggan
            </flux:button>
        </div>

        <flux:input wire:model.live.debounce.300ms="searchPelanggan" placeholder="Cari berdasarkan nama atau WhatsApp" icon="magnifying-glass" class="mb-4 max-w-md" />

        <flux:table>
            <flux:table.columns>
                <flux:table.column>Nama</flux:table.column>
                <flux:table.column>WhatsApp</flux:table.column>
                <flux:table.column>Alamat</flux:table.column>
            </flux:table.columns>
            <flux:table.rows>
                @forelse ($this->cariPelanggan() as $item)
                    <flux:table.row :key="$item['id']">
                        <flux:table.cell>{{ $item['nama'] }}</flux:table.cell>
                        <flux:table.cell>
                            <flux:link :href="$item['wa_url']" target="_blank">{{ $item['wa'] }}</flux:link>
                        </flux:table.cell>
                        <flux:table.cell class="max-w-xs truncate">{{ $item['alamat'] }}</flux:table.cell>
                    </flux:table.row>
                @empty
                    <flux:table.row>
                        <flux:table.cell colspan="3" class="text-center text-slate-500">
                            {{ $this->searchPelanggan === '' ? 'Ketik nama atau WhatsApp untuk mencari pelanggan.' : 'Pelanggan tidak ditemukan.' }}
                        </flux:table.cell>
                    </flux:table.row>
                @endforelse
            </flux:table.rows>
        </flux:table>
    </flux:card>

    <flux:modal wire:model.self="showCreateModal" class="max-w-lg">
        <form wire:submit="simpan" class="space-y-4">
            <flux:heading size="lg">Transaksi Baru</flux:heading>

            <flux:field>
                <flux:label>Pelanggan</flux:label>
                <flux:select wire:model="pelanggan_id" required>
                    <flux:select.option value="">Pilih Pelanggan</flux:select.option>
                    @foreach ($this->daftarPelanggan() as $pelanggan)
                        <flux:select.option :value="$pelanggan->id">{{ $pelanggan->nama }} · {{ $pelanggan->wa }}</flux:select.option>
                    @endforeach
                </flux:select>
                <flux:error name="pelanggan_id" />
            </flux:field>

            <flux:field>
                <flux:label>Tanggal</flux:label>
                <flux:input wire:model="tanggal" type="date" required />
                <flux:error name="tanggal" />
            </flux:field>

            <flux:field>
                <flux:label>Waktu Kirim (opsional)</flux:label>
                <flux:input wire:model="waktu_kirim" type="time" />
            </flux:field>

            <flux:field>
                <flux:label>Jumlah Galon</flux:label>
                <flux:input wire:model.live="jumlah_galon" type="number" min="1" required />
                <flux:error name="jumlah_galon" />
            </flux:field>

            <div class="rounded-lg bg-slate-50 p-4 text-sm dark:bg-slate-800">
                <p>Harga satuan: {{ Format::rupiah((int) $this->detailForm()['harga']) }}</p>
                <p>Stok tersedia: {{ $this->detailForm()['sisa_stok'] }} galon</p>
                <p class="mt-1 font-semibold">Total: {{ Format::rupiah((int) ($this->detailForm()['harga'] * $this->jumlah_galon)) }}</p>
            </div>

            <div class="flex justify-end gap-2">
                <flux:button type="button" variant="ghost" wire:click="resetForm">Batal</flux:button>
                <flux:button type="submit" variant="primary">Simpan</flux:button>
            </div>
        </form>
    </flux:modal>

    <flux:modal wire:model.self="showCreatePelangganModal" class="max-w-md">
        <form wire:submit="buatPelanggan" class="space-y-4">
            <flux:heading size="lg">Tambah Pelanggan</flux:heading>

            <flux:field>
                <flux:label>Nama</flux:label>
                <flux:input wire:model="pelanggan_nama" placeholder="Nama pelanggan" required />
                <flux:error name="pelanggan_nama" />
            </flux:field>

            <flux:field>
                <flux:label>WhatsApp</flux:label>
                <flux:input wire:model="pelanggan_whatsapp" placeholder="08123456789" required />
                <flux:error name="pelanggan_whatsapp" />
            </flux:field>

            <flux:field>
                <flux:label>Alamat</flux:label>
                <flux:textarea wire:model="pelanggan_alamat" rows="3" placeholder="Alamat lengkap" />
                <flux:error name="pelanggan_alamat" />
            </flux:field>

            <div class="flex justify-end gap-2">
                <flux:button type="button" variant="ghost" wire:click="$set('showCreatePelangganModal', false)">Batal</flux:button>
                <flux:button type="submit" variant="primary">Simpan</flux:button>
            </div>
        </form>
    </flux:modal>
</div>
