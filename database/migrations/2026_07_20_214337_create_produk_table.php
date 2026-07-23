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
        Schema::create('produk', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kategori_id')->nullable()->constrained('kategori')->nullOnDelete();
            $table->string('nama', 100)->nullable();
            $table->text('deskripsi')->nullable();
            $table->decimal('hargamodal', 12, 2)->default(0);
            $table->decimal('hargajual', 12, 2)->default(0);
            $table->decimal('stok', 12, 2)->default(0);
            $table->decimal('stok_minimal', 12, 2)->default(0);
            $table->string('foto', 100)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('produk');
    }
};
