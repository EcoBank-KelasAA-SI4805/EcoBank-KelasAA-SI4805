<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('angkut', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('id_pengepul');
            $table->unsignedBigInteger('id_kendaraan');
            $table->string('sopir');
            $table->decimal('muatan_kg', 10, 2);
            $table->date('tanggal');
            $table->enum('status', ['dijadwalkan', 'di jalan', 'selesai']);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('angkut');
    }
};
