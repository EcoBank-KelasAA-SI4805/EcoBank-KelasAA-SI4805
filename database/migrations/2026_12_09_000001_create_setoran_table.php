<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * P-15: CRUD Setoran Sampah (Muhamad Malik Zhafran Badarudin)
     */
    public function up(): void
    {
        // Header transaksi setoran
        Schema::create('setoran', function (Blueprint $table) {
            $table->id();
            $table->foreignId('nasabah_id')->constrained('nasabah')->cascadeOnDelete();
            $table->foreignId('petugas_id')->nullable()->constrained('nasabah')->nullOnDelete();
            $table->date('tanggal');
            $table->decimal('total_berat', 10, 2)->default(0);
            $table->decimal('total_rupiah', 12, 2)->default(0);
            $table->text('catatan')->nullable();
            $table->timestamps();
        });

        // Rincian per jenis sampah. Harga per kg disalin saat transaksi agar
        // perubahan harga di P-03 tidak mengubah setoran lama.
        Schema::create('detail_setoran', function (Blueprint $table) {
            $table->id();
            $table->foreignId('setoran_id')->constrained('setoran')->cascadeOnDelete();
            $table->foreignId('jenis_sampah_id')->constrained('jenis_sampah')->restrictOnDelete();
            $table->decimal('berat', 10, 2);
            $table->decimal('harga_per_kg', 12, 2);
            $table->decimal('subtotal', 12, 2);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('detail_setoran');
        Schema::dropIfExists('setoran');
    }
};
