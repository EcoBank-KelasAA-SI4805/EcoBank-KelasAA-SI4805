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
        if (Schema::hasTable('kendaraan_pengangkut')) {
            return;
        }

        Schema::create('kendaraan_pengangkut', function (Blueprint $table) {
            $table->id();
            $table->string('nama', 120);
            $table->string('nomor_polisi', 20)->unique();
            $table->string('jenis', 80);
            $table->enum('status', ['tersedia', 'servis'])->default('tersedia');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kendaraan_pengangkut');
    }
};
