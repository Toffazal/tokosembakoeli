<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Bersihkan baris duplikat (jika ada), pertahankan ID terbaru per (produk_id, tanggal_prediksi)
        DB::statement("
            DELETE p1 FROM prediksi_penjualan p1
            INNER JOIN prediksi_penjualan p2
            WHERE p1.id < p2.id
              AND p1.produk_id = p2.produk_id
              AND p1.tanggal_prediksi = p2.tanggal_prediksi
        ");

        $existingIndex = DB::select("SHOW INDEX FROM prediksi_penjualan WHERE Key_name = 'prediksi_produk_tanggal_unique'");
        if (empty($existingIndex)) {
            Schema::table('prediksi_penjualan', function (Blueprint $table) {
                $table->unique(['produk_id', 'tanggal_prediksi'], 'prediksi_produk_tanggal_unique');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $existingIndex = DB::select("SHOW INDEX FROM prediksi_penjualan WHERE Key_name = 'prediksi_produk_tanggal_unique'");
        if (!empty($existingIndex)) {
            Schema::table('prediksi_penjualan', function (Blueprint $table) {
                $table->dropUnique('prediksi_produk_tanggal_unique');
            });
        }
    }
};
