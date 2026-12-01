<?php

use App\Actions\Galon\RecordSale;
use App\Models\HargaGalon;
use App\Models\MutasiStok;
use App\Models\Pelanggan;
use App\Models\Transaksi;
use App\Support\Format;
use Flux\Flux;
use Illuminate\Database\Eloquent\Builder;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Validate;
use Livewire\Component;

new #[Layout('layouts::owner')] #[Title('Transaksi')] class extends Component
{
    public string $search = '';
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
    public function transaksi(): array
    {
        $term = '%'.$this->search.'%';

        return Transaksi::with('pelanggan')
            ->when($this->search !== '', function (Builder $query) use ($term): Builder {
                return $query->whereHas('pelanggan', fn (Builder $pelanggan) => $pelanggan
                    ->where('nama', 'like', $term)
                    ->orWhere('whatsapp', 'like', $term));
            })
            ->latest()
            ->limit(30)
            ->get()
            ->map(fn (Transaksi $item): array => [
                'id' => $item->id,
                'nomor' => $item->nomor,
                'nama' => $item->pelanggan->nama,
                'tanggal' => $item->tanggal->format('d M Y'),
                'jumlah_galon' => $item->jumlah_galon,
                'total_harga' => Format::rupiah((int) $item->total_harga),
                'status' => $item->status->label(),
            ])
            ->all();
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

        unset($this->transaksi);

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

        unset($this->daftarPelanggan);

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
    <x-page-heading title="Transaksi" description="Catat penjualan galon dan lihat riwayat transaksi.">
        <x-slot name="action">
            <flux:button icon="plus" variant="primary" wire:click="$set('showCreateModal', true)">Transaksi Baru</flux:button>
        </x-slot>
    </x-page-heading>

    <flux:card>
        <flux:input wire:model.live.debounce.300ms="search" placeholder="Cari nama atau WhatsApp pelanggan" icon="magnifying-glass" class="mb-4" />

        <flux:table>
            <flux:table.columns>
                <flux:table.column>Nomor</flux:table.column>
                <flux:table.column>Pelanggan</flux:table.column>
                <flux:table.column>Tanggal</flux:table.column>
                <flux:table.column>Jumlah</flux:table.column>
                <flux:table.column>Total</flux:table.column>
                <flux:table.column>Status</flux:table.column>
            </flux:table.columns>
            <flux:table.rows>
                @forelse ($this->transaksi() as $item)
                    <flux:table.row :key="$item['id']">
                        <flux:table.cell>{{ $item['nomor'] }}</flux:table.cell>
                        <flux:table.cell>{{ $item['nama'] }}</flux:table.cell>
                        <flux:table.cell>{{ $item['tanggal'] }}</flux:table.cell>
                        <flux:table.cell>{{ $item['jumlah_galon'] }} galon</flux:table.cell>
                        <flux:table.cell>{{ $item['total_harga'] }}</flux:table.cell>
                        <flux:table.cell>{{ $item['status'] }}</flux:table.cell>
                    </flux:table.row>
                @empty
                    <flux:table.row>
                        <flux:table.cell colspan="6" class="text-center text-slate-500">Belum ada transaksi.</flux:table.cell>
                    </flux:table.row>
                @endforelse
            </flux:table.rows>
        </flux:table>
    </flux:card>

    <flux:modal wire:model.self="showCreateModal" class="max-w-lg">
        <form wire:submit="simpan" class="space-y-4">
            <flux:heading size="lg">Transaksi Baru</flux:heading>

            <div class="flex gap-2">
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

                <flux:button type="button" variant="outline" wire:click="$set('showCreatePelangganModal', true)" class="self-end mb-8">
                    Tambah Pelanggan
                </flux:button>
            </div>

            <flux:field>
                <flux:label>Tanggal</flux:label>
                <flux:input wire:model="tanggal" type="date" required />
                <flux:error name="tanggal" />
            </flux:field>

            <flux:field>
                <flux:label>Waktu Kirim (opsional)</flux:label>
                <flux:input wire:model="waktu_kirim" type="time" />
                <flux:error name="waktu_kirim" />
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
