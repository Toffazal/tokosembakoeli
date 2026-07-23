<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PrediksiPenjualan extends Model
{
    use HasFactory;

    protected $table = 'prediksi_penjualan';

    protected $fillable = [
        'produk_id',
        'tanggal_prediksi',
        'prediksi_rf',
        'prediksi_xgb',
        'mae_rf',
        'mae_xgb',
    ];

    protected $casts = [
        'tanggal_prediksi' => 'date',
        'prediksi_rf'      => 'decimal:2',
        'prediksi_xgb'     => 'decimal:2',
        'mae_rf'           => 'decimal:2',
        'mae_xgb'          => 'decimal:2',
    ];

    /**
     * Relasi ke Produk (Many to One)
     */
    public function produk(): BelongsTo
    {
        return $this->belongsTo(Produk::class, 'produk_id');
    }
}
