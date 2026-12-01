<?php

use App\Actions\Galon\AddStockMutation;
use App\Models\MutasiStok;
use App\Support\Format;
use Flux\Flux;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Validate;
use Livewire\Component;

new #[Layout('layouts::owner')] #[Title('Mutasi Stok')] class extends Component
{
    public bool $showCreateModal = false;

    #[Validate('required|integer|min:1', onUpdate: false)]
    public int $qty = 1;

    #[Validate('nullable|string|max:150', onUpdate: false)]
    public string $keterangan = '';

    /** @return array<int, array<string, mixed>> */
    #[Computed]
    public function mutasi(): array
    {
        return MutasiStok::with('pencatat')
            ->latest()
            ->limit(20)
            ->get()
            ->map(fn (MutasiStok $item): array => [
                'id' => $item->id,
                'tanggal' => $item->tanggal->format('d M Y'),
                'jenis' => $item->jenis->label(),
                'jumlah' => $item->jumlah,
                'keterangan' => $item->keterangan ?? '-',
                'pencatat' => $item->pencatat?->nama ?? '-',
            ])
            ->all();
    }

    public function tambahStok(AddStockMutation $action): void
    {
        $validated = $this->validate();

        $action->handle([
            'qty' => $validated['qty'],
            'pemasok' => $validated['keterangan'] === '' ? null : $validated['keterangan'],
        ]);

        unset($this->mutasi);

        $this->reset('qty', 'keterangan');
        $this->showCreateModal = false;

        Flux::toast(variant: 'success', text: 'Stok galon berhasil ditambah.');
    }
}; ?>

<div class="w-full space-y-6">
    <x-page-heading title="Mutasi Stok" description="Catat penambahan galon dan pantau mutasi stok.">
        <x-slot name="action">
            <flux:button icon="plus" variant="primary" wire:click="$set('showCreateModal', true)">Tambah Stok</flux:button>
        </x-slot>
    </x-page-heading>

    <flux:card>
        <div class="mb-4 flex items-center justify-between gap-3">
            <div>
                <flux:heading size="lg">Mutasi Stok</flux:heading>
                <p class="mt-1 text-xs text-slate-500">Sisa {{ MutasiStok::stokSaatIni() }} galon</p>
            </div>
        </div>

        <flux:table>
            <flux:table.columns>
                <flux:table.column>Tanggal</flux:table.column>
                <flux:table.column>Jenis</flux:table.column>
                <flux:table.column>Jumlah</flux:table.column>
                <flux:table.column>Keterangan</flux:table.column>
                <flux:table.column>Pencatat</flux:table.column>
            </flux:table.columns>
            <flux:table.rows>
                @forelse ($this->mutasi() as $item)
                    <flux:table.row :key="$item['id']">
                        <flux:table.cell>{{ $item['tanggal'] }}</flux:table.cell>
                        <flux:table.cell>{{ $item['jenis'] }}</flux:table.cell>
                        <flux:table.cell>{{ $item['jumlah'] }}</flux:table.cell>
                        <flux:table.cell>{{ $item['keterangan'] }}</flux:table.cell>
                        <flux:table.cell>{{ $item['pencatat'] }}</flux:table.cell>
                    </flux:table.row>
                @empty
                    <flux:table.row>
                        <flux:table.cell colspan="5" class="text-center text-slate-500">Belum ada mutasi stok.</flux:table.cell>
                    </flux:table.row>
                @endforelse
            </flux:table.rows>
        </flux:table>
    </flux:card>

    <flux:modal wire:model.self="showCreateModal" class="max-w-md">
        <form wire:submit="tambahStok" class="space-y-4">
            <flux:heading size="lg">Tambah Stok Galon</flux:heading>

            <flux:field>
                <flux:label>Jumlah Galon</flux:label>
                <flux:input wire:model="qty" type="number" min="1" required autofocus />
                <flux:error name="qty" />
            </flux:field>

            <flux:field>
                <flux:label>Keterangan</flux:label>
                <flux:input wire:model="keterangan" type="text" placeholder="Nama agen / catatan" />
                <flux:error name="keterangan" />
            </flux:field>

            <div class="flex justify-end gap-2">
                <flux:button type="button" variant="ghost" wire:click="$set('showCreateModal', false)">Batal</flux:button>
                <flux:button type="submit" variant="primary">Simpan</flux:button>
            </div>
        </form>
    </flux:modal>
</div>
