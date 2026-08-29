<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RiwayatTraining extends Model
{
    use HasFactory;

    protected $table = 'riwayat_training';

    protected $fillable = [
        'kode_training',
        'tipe_pemicu',
        'user_id',
        'status',
        'waktu_mulai',
        'waktu_selesai',
        'durasi_detik',
        'pesan_error',
        'total_transaksi',
        'total_produk',
        'tanggal_data_awal',
        'tanggal_data_akhir',
        'mae_rf',
        'rmse_rf',
        'r2_rf',
        'mae_xgb',
        'rmse_xgb',
        'r2_xgb',
        'model_terbaik',
        'parameters_payload',
        'metrics_payload',
        'prediksi_payload',
    ];

    protected $casts = [
        'waktu_mulai'        => 'datetime',
        'waktu_selesai'      => 'datetime',
        'tanggal_data_awal'  => 'date',
        'tanggal_data_akhir' => 'date',
        'durasi_detik'       => 'decimal:2',
        'mae_rf'             => 'decimal:4',
        'rmse_rf'            => 'decimal:4',
        'r2_rf'              => 'decimal:4',
        'mae_xgb'            => 'decimal:4',
        'rmse_xgb'           => 'decimal:4',
        'r2_xgb'             => 'decimal:4',
        'parameters_payload' => 'array',
        'metrics_payload'    => 'array',
        'prediksi_payload'   => 'array',
    ];

    /**
     * Relasi ke User (jika training dipicu manual oleh admin)
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
