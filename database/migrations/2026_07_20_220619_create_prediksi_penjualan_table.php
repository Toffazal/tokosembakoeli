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
        Schema::create('prediksi_penjualan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('produk_id')->nullable()->constrained('produk')->nullOnDelete();
            $table->date('tanggal_prediksi')->nullable();
            $table->decimal('prediksi_rf', 12, 2)->default(0);
            $table->decimal('prediksi_xgb', 12, 2)->default(0);
            $table->decimal('mae_rf', 12, 2)->nullable();
            $table->decimal('mae_xgb', 12, 2)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('prediksi_penjualan');
    }
};
