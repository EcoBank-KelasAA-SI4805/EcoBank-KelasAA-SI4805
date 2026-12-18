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
        Schema::table('angkut', function (Blueprint $table) {
            $table->foreign('id_pengepul')->references('id')->on('pengepul')->restrictOnDelete();
            $table->foreign('id_kendaraan')->references('id')->on('kendaraan_pengangkut')->restrictOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('angkut', function (Blueprint $table) {
            $table->dropForeign(['id_pengepul']);
            $table->dropForeign(['id_kendaraan']);
        });
    }
};
