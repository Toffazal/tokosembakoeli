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
        Schema::create('transaksi', function (Blueprint $table) {
            $table->id();
            $table->string('kode_transaksi', 50)->nullable();
            $table->decimal('total', 12, 2)->default(0);
            $table->decimal('keuntungan', 12, 2)->default(0);
            $table->date('tanggal')->nullable();
            $table->string('hari', 50);
            $table->integer('bulan');
            $table->integer('tahun');
            $table->boolean('is_weekend')->default(false);
            $table->boolean('is_libur_nasional')->default(false);
            $table->boolean('is_ramadhan')->default(false);
            $table->boolean('is_idul_fitri')->default(false);
            $table->boolean('is_idul_adha')->default(false);
            $table->boolean('is_tahun_baru')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transaksi');
    }
};
