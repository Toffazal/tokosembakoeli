<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Produk extends Model
{
    use HasFactory;

    protected $table = 'produk';

    protected $fillable = [
        'kategori_id',
        'nama',
        'deskripsi',
        'hargamodal',
        'hargajual',
        'stok',
        'stok_minimal',
        'foto',
    ];

    protected $casts = [
        'hargamodal'   => 'decimal:2',
        'hargajual'    => 'decimal:2',
        'stok'         => 'float',
        'stok_minimal' => 'float',
    ];

    /**
     * Relasi ke Kategori (Many to One)
     */
    public function kategori(): BelongsTo
    {
        return $this->belongsTo(Kategori::class, 'kategori_id');
    }

    /**
     * Relasi ke TransaksiDetail (One to Many)
     */
    public function transaksiDetail(): HasMany
    {
        return $this->hasMany(TransaksiDetail::class, 'produk_id');
    }

    /**
     * Relasi ke PrediksiPenjualan (One to Many)
     */
    public function prediksiPenjualan(): HasMany
    {
        return $this->hasMany(PrediksiPenjualan::class, 'produk_id');
    }

    /**
     * Relasi ke RiwayatStok (One to Many)
     */
    public function riwayatStok(): HasMany
    {
        return $this->hasMany(RiwayatStok::class, 'produk_id');
    }
}
