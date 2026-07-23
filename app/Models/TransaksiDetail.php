<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TransaksiDetail extends Model
{
    use HasFactory;

    protected $table = 'transaksi_detail';

    protected $fillable = [
        'transaksi_id',
        'produk_id',
        'hargamodal',
        'hargajual',
        'jumlah',
        'subtotal',
    ];

    protected $casts = [
        'hargamodal' => 'decimal:2',
        'hargajual'  => 'decimal:2',
        'jumlah'     => 'float',
        'subtotal'   => 'decimal:2',
    ];

    /**
     * Relasi ke Transaksi (Many to One)
     */
    public function transaksi(): BelongsTo
    {
        return $this->belongsTo(Transaksi::class, 'transaksi_id');
    }

    /**
     * Relasi ke Produk (Many to One)
     */
    public function produk(): BelongsTo
    {
        return $this->belongsTo(Produk::class, 'produk_id');
    }
}
