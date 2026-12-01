<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('harga_galon', function (Blueprint $table) {
            $table->id();
            $table->decimal('harga', 12, 2);
            $table->date('tanggal_berlaku');
            $table->text('keterangan')->nullable();
            $table->boolean('is_active')->default(false);
            $table->timestamps();

            $table->index(['is_active', 'tanggal_berlaku']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('harga_galon');
    }
};
