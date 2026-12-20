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
        if (Schema::hasTable('pengepul')) {
            return;
        }

        Schema::create('pengepul', function (Blueprint $table) {
            $table->id();
            $table->string('nama', 120);
            $table->string('kontak', 50);
            $table->text('alamat');
            $table->text('jenis_dibeli');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pengepul');
    }
};
