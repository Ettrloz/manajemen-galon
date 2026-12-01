<?php

use App\Enums\TransaksiStatus;
use App\Models\Pelanggan;
use App\Support\Format;
use Flux\Flux;
use Illuminate\Database\Eloquent\Builder;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Validate;
use Livewire\Component;

new #[Layout('layouts::owner')] #[Title('Data Pelanggan')] class extends Component
{
    public string $search = '';
    public bool $showCreateModal = false;

    #[Validate('required|string|max:100', onUpdate: false)]
    public string $nama = '';

    #[Validate('required|string|max:50|unique:pelanggan,whatsapp', onUpdate: false)]
    public string $whatsapp = '';

    #[Validate('required|string|max:500', onUpdate: false)]
    public string $alamat = '';

    #[Validate('nullable|string|max:500', onUpdate: false)]
    public string $catatan = '';

    /** @return array<int, array<string, mixed>> */
    #[Computed]
    public function pelanggan(): array
    {
        $term = '%'.$this->search.'%';

        return Pelanggan::query()
            ->when($this->search !== '', function (Builder $query) use ($term): Builder {
                return $query->where('nama', 'like', $term)
                    ->orWhere('whatsapp', 'like', $term);
            })
            ->withCount(['transaksi as total_transaksi' => fn (Builder $query): Builder => $query
                ->where('status', TransaksiStatus::Selesai)])
            ->withSum(['transaksi as total_gallon' => fn (Builder $query): Builder => $query
                ->where('status', TransaksiStatus::Selesai)], 'jumlah_galon')
            ->latest()
            ->limit(50)
            ->get()
            ->map(fn (Pelanggan $item): array => [
                'id' => $item->id,
                'nama' => $item->nama,
                'whatsapp' => $item->whatsapp,
                'wa_url' => Format::whatsapp($item->whatsapp),
                'alamat' => $item->alamat,
                'catatan' => $item->catatan ?? '-',
                'total_gallon' => (int) ($item->total_gallon ?? 0),
                'total_transaksi' => (int) $item->total_transaksi,
            ])
            ->all();
    }

    public function simpan(): void
    {
        $validated = $this->validate();

        Pelanggan::create([
            'nama' => $validated['nama'],
            'whatsapp' => $validated['whatsapp'],
            'alamat' => $validated['alamat'],
            'catatan' => $validated['catatan'] === '' ? null : $validated['catatan'],
        ]);

        unset($this->pelanggan);

        $this->reset('nama', 'whatsapp', 'alamat', 'catatan');
        $this->showCreateModal = false;

        Flux::toast(variant: 'success', text: 'Pelanggan berhasil ditambahkan.');
    }
}; ?>

<div class="w-full space-y-6">
    <x-page-heading title="Data Pelanggan" description="Kelola pelanggan dan pantau riwayat pembelian galon.">
        <x-slot name="action">
            <flux:button icon="plus" variant="primary" wire:click="$set('showCreateModal', true)">Tambah Pelanggan</flux:button>
        </x-slot>
    </x-page-heading>

    <flux:input wire:model.live.debounce.300ms="search" placeholder="Cari nama atau WhatsApp pelanggan" icon="magnifying-glass" class="max-w-md" />

    <flux:card>
        <flux:table>
            <flux:table.columns>
                <flux:table.column>Pelanggan</flux:table.column>
                <flux:table.column>Alamat</flux:table.column>
                <flux:table.column>Total Galon</flux:table.column>
                <flux:table.column>Transaksi</flux:table.column>
            </flux:table.columns>
            <flux:table.rows>
                @forelse ($this->pelanggan() as $pelanggan)
                    <flux:table.row :key="'pelanggan-'.$pelanggan['id']">
                        <flux:table.cell>
                            <div class="font-medium text-slate-900 dark:text-slate-100">{{ $pelanggan['nama'] }}</div>
                            <flux:link href="{{ $pelanggan['wa_url'] }}" target="_blank" class="text-xs">{{ $pelanggan['whatsapp'] }}</flux:link>
                            <div class="mt-1 text-xs text-slate-500">{{ $pelanggan['catatan'] }}</div>
                        </flux:table.cell>
                        <flux:table.cell class="max-w-xs truncate">{{ $pelanggan['alamat'] }}</flux:table.cell>
                        <flux:table.cell>{{ $pelanggan['total_gallon'] }} galon</flux:table.cell>
                        <flux:table.cell>{{ $pelanggan['total_transaksi'] }} transaksi</flux:table.cell>
                    </flux:table.row>
                @empty
                    <flux:table.row>
                        <flux:table.cell colspan="4" class="text-center text-slate-500">Belum ada pelanggan.</flux:table.cell>
                    </flux:table.row>
                @endforelse
            </flux:table.rows>
        </flux:table>
    </flux:card>

    <flux:modal wire:model.self="showCreateModal" class="max-w-lg">
        <form wire:submit="simpan" class="space-y-4">
            <flux:heading size="lg">Tambah Pelanggan</flux:heading>

            <flux:field>
                <flux:label>Nama</flux:label>
                <flux:input wire:model="nama" required autocomplete="name" />
                <flux:error name="nama" />
            </flux:field>

            <flux:field>
                <flux:label>WhatsApp</flux:label>
                <flux:input wire:model="whatsapp" placeholder="08123456789" required autocomplete="tel" />
                <flux:error name="whatsapp" />
            </flux:field>

            <flux:field>
                <flux:label>Alamat</flux:label>
                <flux:textarea wire:model="alamat" rows="3" required />
                <flux:error name="alamat" />
            </flux:field>

            <flux:field>
                <flux:label>Catatan</flux:label>
                <flux:textarea wire:model="catatan" rows="2" />
                <flux:error name="catatan" />
            </flux:field>

            <div class="flex justify-end gap-2">
                <flux:button type="button" variant="ghost" wire:click="$set('showCreateModal', false)">Batal</flux:button>
                <flux:button type="submit" variant="primary">Simpan</flux:button>
            </div>
        </form>
    </flux:modal>
</div>
