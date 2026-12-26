<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Bonus promo disalin saat transaksi, sama seperti harga per kg.
        if (! Schema::hasColumn('detail_setoran', 'bonus_per_kg')) {
            Schema::table('detail_setoran', function (Blueprint $table) {
                $table->decimal('bonus_per_kg', 12, 2)->default(0)->after('harga_per_kg');
            });
        }

        // Poin yang diberikan dari setoran ini. Setoran lama bernilai 0.
        if (! Schema::hasColumn('setoran', 'poin')) {
            Schema::table('setoran', function (Blueprint $table) {
                $table->unsignedInteger('poin')->default(0)->after('total_rupiah');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('detail_setoran', 'bonus_per_kg')) {
            Schema::table('detail_setoran', function (Blueprint $table) {
                $table->dropColumn('bonus_per_kg');
            });
        }

        if (Schema::hasColumn('setoran', 'poin')) {
            Schema::table('setoran', function (Blueprint $table) {
                $table->dropColumn('poin');
            });
        }
    }
};
