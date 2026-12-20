<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('jenis_sampah', 'stok_kg')) {
            Schema::table('jenis_sampah', function (Blueprint $table) {
                $table->decimal('stok_kg', 12, 2)->default(0)->after('harga_per_kg');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('jenis_sampah', 'stok_kg')) {
            Schema::table('jenis_sampah', function (Blueprint $table) {
                $table->dropColumn('stok_kg');
            });
        }
    }
};
