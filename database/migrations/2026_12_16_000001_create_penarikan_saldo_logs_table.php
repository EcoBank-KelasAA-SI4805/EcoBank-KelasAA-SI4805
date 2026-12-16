<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('penarikan_saldo_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('penarikan_saldo_id')->constrained('penarikan_saldo')->cascadeOnDelete();
            $table->foreignId('diubah_oleh_id')->nullable()->constrained('nasabah')->nullOnDelete();
            $table->string('status_lama', 30)->nullable();
            $table->string('status_baru', 30);
            $table->text('catatan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('penarikan_saldo_logs');
    }
};