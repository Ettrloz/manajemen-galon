<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('status_pengiriman', function (Blueprint $table) {
            $table->id();
            $table->string('nama_status', 30);
            $table->timestamps();
        });

        DB::table('status_pengiriman')->insert([
            ['nama_status' => 'Dijadwalkan', 'created_at' => now(), 'updated_at' => now()],
            ['nama_status' => 'Sedang Diantar', 'created_at' => now(), 'updated_at' => now()],
            ['nama_status' => 'Selesai', 'created_at' => now(), 'updated_at' => now()],
            ['nama_status' => 'Dibatalkan', 'created_at' => now(), 'updated_at' => now()],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('status_pengiriman');
    }
};
