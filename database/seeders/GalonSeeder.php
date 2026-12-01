<?php

namespace Database\Seeders;

use App\Enums\MutasiJenis;
use App\Enums\UserRole;
use App\Models\HargaGalon;
use App\Models\JadwalKirim;
use App\Models\MutasiStok;
use App\Models\Pelanggan;
use App\Models\StatusPengiriman;
use App\Models\Transaksi;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class GalonSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $password = 'rahasia123';

        // Create admin user
        $admin = User::create([
            'nama' => 'Budi Santoso',
            'email' => 'budi@depotgalon.id',
            'password' => $password,
            'role' => UserRole::Admin,
        ]);

        // Create pelanggan (tanpa user)
        $pelanggan1 = Pelanggan::create([
            'nama' => 'Siti Rahayu',
            'whatsapp' => '081200000002',
            'alamat' => 'Jl. Melati No. 12, Bandung',
            'catatan' => 'Datang sore hari.',
        ]);

        $pelanggan2 = Pelanggan::create([
            'nama' => 'Dewi Kartika',
            'whatsapp' => '081200000003',
            'alamat' => 'Jl. Anggrek No. 8, Bandung',
            'catatan' => null,
        ]);

        $pelanggan3 = Pelanggan::create([
            'nama' => 'Andi Pratama',
            'whatsapp' => '081200000004',
            'alamat' => 'Jl. Kenanga No. 21, Bandung',
            'catatan' => 'Hubungi sebelum pengiriman.',
        ]);

        // Active price
        $harga = HargaGalon::create([
            'harga' => 25000,
            'tanggal_berlaku' => today()->subDays(30),
            'is_active' => true,
        ]);

        // Initial stock
        MutasiStok::create([
            'tanggal' => today()->subDays(10)->toDateString(),
            'jenis' => MutasiJenis::Masuk,
            'jumlah' => 100,
            'keterangan' => 'Stok awal galon',
            'pencatat_id' => $admin->id,
        ]);

        // Sample transaksi
        $samples = [
            ['pelanggan' => $pelanggan1->id, 'hari' => 1, 'jumlah' => 2],
            ['pelanggan' => $pelanggan2->id, 'hari' => 2, 'jumlah' => 1],
            ['pelanggan' => $pelanggan3->id, 'hari' => 3, 'jumlah' => 3],
            ['pelanggan' => $pelanggan1->id, 'hari' => 4, 'jumlah' => 2],
            ['pelanggan' => $pelanggan2->id, 'hari' => 5, 'jumlah' => 4],
        ];

        foreach ($samples as $sample) {
            $tanggal = today()->subDays($sample['hari'])->toDateString();
            $jumlah = (int) $sample['jumlah'];

            $transaksi = Transaksi::create([
                'pelanggan_id' => $sample['pelanggan'],
                'tanggal' => $tanggal,
                'jumlah_galon' => $jumlah,
                'harga_satuan' => $harga->harga,
                'total_harga' => $jumlah * (int) $harga->harga,
                'status' => 'selesai',
            ]);

            MutasiStok::create([
                'tanggal' => $tanggal,
                'jenis' => MutasiJenis::Keluar,
                'jumlah' => $jumlah,
                'keterangan' => 'Penjualan transaksi #'.$transaksi->id.' ke pelanggan '.Pelanggan::find($sample['pelanggan'])->nama,
                'pencatat_id' => $admin->id,
            ]);
        }

        // Sample jadwal kirim
        $statusDijadwalkan = StatusPengiriman::idFor(StatusPengiriman::Dijadwalkan);

        JadwalKirim::create([
            'pelanggan_id' => $pelanggan1->id,
            'tanggal_kirim' => today()->addDay()->toDateString(),
            'waktu_kirim' => '09:00',
            'jumlah_galon' => 3,
            'alamat_tujuan' => $pelanggan1->alamat,
            'status_pengiriman_id' => $statusDijadwalkan,
        ]);
    }
}
