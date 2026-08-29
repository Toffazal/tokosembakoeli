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
        Schema::create('riwayat_training', function (Blueprint $table) {
            $table->id();
            $table->string('kode_training', 50)->unique();
            $table->enum('tipe_pemicu', ['otomatis', 'manual'])->default('otomatis');
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            
            // Status & Waktu Eksekusi
            $table->enum('status', ['pending', 'running', 'success', 'failed'])->default('pending');
            $table->dateTime('waktu_mulai');
            $table->dateTime('waktu_selesai')->nullable();
            $table->decimal('durasi_detik', 8, 2)->nullable();
            $table->text('pesan_error')->nullable();

            // Ringkasan Dataset
            $table->unsignedInteger('total_transaksi')->default(0);
            $table->unsignedInteger('total_produk')->default(0);
            $table->date('tanggal_data_awal')->nullable();
            $table->date('tanggal_data_akhir')->nullable();

            // Metrik Evaluasi Model
            $table->decimal('mae_rf', 8, 4)->nullable();
            $table->decimal('rmse_rf', 8, 4)->nullable();
            $table->decimal('r2_rf', 8, 4)->nullable();
            
            $table->decimal('mae_xgb', 8, 4)->nullable();
            $table->decimal('rmse_xgb', 8, 4)->nullable();
            $table->decimal('r2_xgb', 8, 4)->nullable();
            
            $table->string('model_terbaik', 50)->nullable();

            // Payload & Data JSON
            $table->json('parameters_payload')->nullable();
            $table->json('metrics_payload')->nullable();
            $table->json('prediksi_payload')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('riwayat_training');
    }
};
