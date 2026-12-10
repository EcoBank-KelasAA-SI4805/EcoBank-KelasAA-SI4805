<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('mutasi_stok', function (Blueprint $table) {
            $table->id();
            $table->foreignId('jenis_sampah_id')->constrained('jenis_sampah')->restrictOnDelete();
            $table->string('tipe', 20);                 // masuk | keluar | penyesuaian
            $table->decimal('berat', 10, 2);            // nilai absolut (kg)
            $table->decimal('perubahan', 10, 2);        // bertanda: + menambah, - mengurangi stok
            $table->decimal('stok_sebelum', 10, 2);     // snapshot saat dicatat
            $table->decimal('stok_sesudah', 10, 2);
            $table->decimal('stok_fisik', 10, 2)->nullable(); // hanya untuk penyesuaian (opname)
            $table->string('alasan', 255);
            $table->date('tanggal');
            $table->foreignId('dicatat_oleh')->nullable()->constrained('nasabah')->nullOnDelete();
            $table->timestamps();

            $table->index(['jenis_sampah_id', 'tanggal']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mutasi_stok');
    }
};
