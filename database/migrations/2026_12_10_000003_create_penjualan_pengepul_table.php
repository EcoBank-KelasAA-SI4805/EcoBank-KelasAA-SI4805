<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('penjualan_pengepul', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('pengepul_id')->index();
            $table->foreignId('jenis_sampah_id')->constrained('jenis_sampah')->restrictOnDelete();
            $table->foreignId('petugas_id')->nullable()->constrained('nasabah')->nullOnDelete();
            $table->date('tanggal_penjualan');
            $table->decimal('berat_kg', 10, 2);
            $table->decimal('harga_jual_per_kg', 12, 2);
            $table->decimal('total_pendapatan', 14, 2);
            $table->text('catatan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('penjualan_pengepul');
    }
};
