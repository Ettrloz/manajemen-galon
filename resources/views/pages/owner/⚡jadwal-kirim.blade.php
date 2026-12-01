<?php

use App\Actions\Galon\AdvanceJadwalKirim;
use App\Models\JadwalKirim;
use App\Models\MutasiStok;
use App\Models\Pelanggan;
use App\Models\StatusPengiriman;
use App\Support\Format;
use Flux\Flux;
use Illuminate\Database\Eloquent\Builder;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Validate;
use Livewire\Component;

new #[Layout('layouts::owner')] #[Title('Jadwal Kirim')] class extends Component
{
    public string $search = '';
    public bool $showCreateModal = false;

    #[Validate('required|exists:pelanggan,id', onUpdate: false)]
    public int $pelanggan_id = 0;

    #[Validate('required|date|after_or_equal:today', onUpdate: false)]
    public string $tanggal_kirim = '';

    #[Validate('required|date_format:H:i', onUpdate: false)]
    public string $waktu_kirim = '09:00';

    #[Validate('required|integer|min:1', onUpdate: false)]
    public int $jumlah_galon = 1;

    #[Validate('required|string|max:500', onUpdate: false)]
    public string $alamat_tujuan = '';

    public function mount(): void
    {
        $this->tanggal_kirim = now()->addDay()->toDateString();
    }

    /** @return array<int, array<string, mixed>> */
    #[Computed]
    public function pesanan(): array
    {
        $term = '%'.$this->search.'%';

        return JadwalKirim::with('pelanggan', 'statusPengiriman')
            ->when($this->search !== '', function (Builder $query) use ($term): Builder {
                return $query->whereHas('pelanggan', fn (Builder $pelanggan) => $pelanggan
                    ->where('nama', 'like', $term)
                    ->orWhere('whatsapp', 'like', $term));
            })
            ->orderByRaw("
                CASE status_pengiriman_id
                    WHEN (SELECT id FROM status_pengiriman WHERE nama_status = 'Dijadwalkan') THEN 1
                    WHEN (SELECT id FROM status_pengiriman WHERE nama_status = 'Sedang Diantar') THEN 2
                    WHEN (SELECT id FROM status_pengiriman WHERE nama_status = 'Selesai') THEN 3
                    WHEN (SELECT id FROM status_pengiriman WHERE nama_status = 'Dibatalkan') THEN 4
                    ELSE 5
                END
            ")
            ->orderBy('tanggal_kirim')
            ->orderBy('waktu_kirim')
            ->get()
            ->map(fn (JadwalKirim $item): array => [
                'id' => $item->id,
                'nama' => $item->pelanggan->nama,
                'wa_url' => Format::whatsapp($item->pelanggan->whatsapp),
                'jumlah_galon' => $item->jumlah_galon,
                'tanggal_kirim' => $item->tanggal_kirim->format('d M Y'),
                'waktu_kirim' => $item->waktu_kirim,
                'status' => $item->statusPengiriman?->nama_status ?? '-',
                'stok_cukup' => MutasiStok::stokSaatIni() >= $item->jumlah_galon,
            ])
            ->all();
    }

    /** @return array<int, string> */
    #[Computed]
    public function statuses(): array
    {
        return StatusPengiriman::options();
    }

    /** @return array<int, string> */
    public function opsiStatus(string $current): array
    {
        return AdvanceJadwalKirim::allowedNext($current);
    }

    public function ubahStatus(int $id, string $status, AdvanceJadwalKirim $action): void
    {
        $jadwal = JadwalKirim::findOrFail($id);

        $updated = $action->handle($jadwal, $status);

        unset($this->pesanan);

        Flux::toast(variant: 'success', text: 'Jadwal #'.$updated->id.' kini '.$status.'.');
    }

    public function simpan(\App\Actions\Galon\CreateJadwalKirim $action): void
    {
        $validated = $this->validate();

        $action->handle([
            'pelanggan_id' => $validated['pelanggan_id'],
            'tanggal_kirim' => $validated['tanggal_kirim'],
            'waktu_kirim' => $validated['waktu_kirim'],
            'jumlah_galon' => $validated['jumlah_galon'],
            'alamat_tujuan' => $validated['alamat_tujuan'],
        ]);

        unset($this->pesanan);

        $this->reset('jumlah_galon', 'alamat_tujuan');
        $this->jumlah_galon = 1;
        $this->showCreateModal = false;

        Flux::toast(variant: 'success', text: 'Jadwal kirim berhasil dibuat.');
    }

    public function warnaBadge(string $status): string
    {
        return match ($status) {
            \App\Models\StatusPengiriman::Dijadwalkan => 'bg-amber-100 text-amber-700',
            \App\Models\StatusPengiriman::SedangDiantar => 'bg-sky-100 text-sky-700',
            \App\Models\StatusPengiriman::Selesai => 'bg-emerald-100 text-emerald-700',
            \App\Models\StatusPengiriman::Dibatalkan => 'bg-red-100 text-red-700',
            default => 'bg-slate-100 text-slate-600',
        };
    }
}; ?>

<div class="w-full space-y-6">
    <x-page-heading title="Jadwal Kirim" description="Kelola jadwal pengiriman galon ke pelanggan.">
        <x-slot name="action">
            <flux:button icon="plus" variant="primary" wire:click="$set('showCreateModal', true)">Tambah Jadwal Kirim</flux:button>
        </x-slot>
    </x-page-heading>

    <flux:input wire:model.live.debounce.300ms="search" placeholder="Cari pelanggan" icon="magnifying-glass" class="max-w-md" />

    <flux:card>
        <flux:table>
            <flux:table.columns>
                <flux:table.column>Pelanggan</flux:table.column>
                <flux:table.column>Jumlah</flux:table.column>
                <flux:table.column>Tanggal</flux:table.column>
                <flux:table.column>Jam</flux:table.column>
                <flux:table.column>Status</flux:table.column>
                <flux:table.column>Aksi</flux:table.column>
            </flux:table.columns>
            <flux:table.rows>
                @forelse ($this->pesanan() as $jadwal)
                    <flux:table.row :key="'jadwal-'.$jadwal['id']">
                        <flux:table.cell>
                            <flux:link href="{{ $jadwal['wa_url'] }}" target="_blank">{{ $jadwal['nama'] }}</flux:link>
                        </flux:table.cell>
                        <flux:table.cell>{{ $jadwal['jumlah_galon'] }} galon</flux:table.cell>
                        <flux:table.cell>{{ $jadwal['tanggal_kirim'] }}</flux:table.cell>
                        <flux:table.cell>{{ $jadwal['waktu_kirim'] }}</flux:table.cell>
                        <flux:table.cell>
                            <flux:badge :class="$this->warnaBadge($jadwal['status'])">{{ $jadwal['status'] }}</flux:badge>
                        </flux:table.cell>
                        <flux:table.cell>
                            @if ($this->opsiStatus($jadwal['status']) !== [])
                                <div class="flex flex-wrap gap-1">
                                    @foreach ($this->opsiStatus($jadwal['status']) as $target)
                                        <flux:button
                                            size="sm"
                                            :variant="$target === \App\Models\StatusPengiriman::Dibatalkan ? 'danger' : 'primary'"
                                            wire:click="ubahStatus({{ $jadwal['id'] }}, '{{ $target }}')"
                                        >
                                            {{ $target }}
                                        </flux:button>
                                    @endforeach
                                </div>
                            @endif
                        </flux:table.cell>
                    </flux:table.row>
                @empty
                    <flux:table.row>
                        <flux:table.cell colspan="6" class="text-center text-slate-500">Belum ada jadwal kirim.</flux:table.cell>
                    </flux:table.row>
                @endforelse
            </flux:table.rows>
        </flux:table>
    </flux:card>

    <flux:modal wire:model.self="showCreateModal" class="max-w-lg">
        <form wire:submit="simpan" class="space-y-4">
            <flux:heading size="lg">Buat Jadwal Kirim</flux:heading>

            <flux:field>
                <flux:label>Pelanggan</flux:label>
                <flux:select wire:model="pelanggan_id" required>
                    @foreach (\App\Models\Pelanggan::orderBy('id')->get() as $pelanggan)
                        <flux:select.option :value="$pelanggan->id">{{ $pelanggan->nama }} - {{ $pelanggan->wa }}</flux:select.option>
                    @endforeach
                </flux:select>
                <flux:error name="pelanggan_id" />
            </flux:field>

            <flux:field>
                <flux:label>Tanggal Kirim</flux:label>
                <flux:input wire:model="tanggal_kirim" type="date" required />
                <flux:error name="tanggal_kirim" />
            </flux:field>

            <flux:field>
                <flux:label>Jam Kirim</flux:label>
                <flux:input wire:model="waktu_kirim" type="time" required />
                <flux:error name="waktu_kirim" />
            </flux:field>

            <flux:field>
                <flux:label>Alamat Tujuan</flux:label>
                <flux:textarea wire:model="alamat_tujuan" rows="3" required />
                <flux:error name="alamat_tujuan" />
            </flux:field>

            <flux:field>
                <flux:label>Jumlah Galon</flux:label>
                <flux:input wire:model.live="jumlah_galon" type="number" min="1" required />
                <flux:error name="jumlah_galon" />
            </flux:field>

            <div class="flex justify-end gap-2">
                <flux:button type="button" variant="ghost" wire:click="$set('showCreateModal', false)">Batal</flux:button>
                <flux:button type="submit" variant="primary">Simpan</flux:button>
            </div>
        </form>
    </flux:modal>
</div>