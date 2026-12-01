<?php

namespace Database\Seeders;

use App\Models\StatusPengiriman;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class StatusPengirimanSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        foreach (StatusPengiriman::options() as $namaStatus) {
            DB::table('status_pengiriman')->updateOrInsert(
                ['nama_status' => $namaStatus],
                ['created_at' => now(), 'updated_at' => now()],
            );
        }
    }
}
