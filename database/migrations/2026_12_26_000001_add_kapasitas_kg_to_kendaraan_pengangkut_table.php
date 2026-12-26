<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('kendaraan_pengangkut', 'kapasitas_kg')) {
            Schema::table('kendaraan_pengangkut', function (Blueprint $table) {
                $table->decimal('kapasitas_kg', 10, 2)->nullable()->after('jenis');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('kendaraan_pengangkut', 'kapasitas_kg')) {
            Schema::table('kendaraan_pengangkut', function (Blueprint $table) {
                $table->dropColumn('kapasitas_kg');
            });
        }
    }
};
