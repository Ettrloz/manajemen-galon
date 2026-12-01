<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jadwal_kirim', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pelanggan_id')->constrained('pelanggan')->cascadeOnDelete();
            $table->date('tanggal_kirim');
            $table->time('waktu_kirim');
            $table->unsignedInteger('jumlah_galon');
            $table->text('alamat_tujuan')->nullable();
            $table->foreignId('status_pengiriman_id')->constrained('status_pengiriman')->restrictOnDelete();

            $table->timestamps();

            $table->index(['status_pengiriman_id', 'tanggal_kirim']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jadwal_kirim');
    }
};
