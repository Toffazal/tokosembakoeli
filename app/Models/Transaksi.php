<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Transaksi extends Model
{
    use HasFactory;

    protected $table = 'transaksi';

    protected $fillable = [
        'kode_transaksi',
        'total',
        'keuntungan',
        'bayar',
        'kembalian',
        'tanggal',
        'hari',
        'bulan',
        'tahun',
        'is_weekend',
        'is_libur_nasional',
        'is_ramadhan',
        'is_idul_fitri',
        'is_idul_adha',
        'is_tahun_baru',
    ];

    protected $casts = [
        'total'             => 'decimal:2',
        'keuntungan'        => 'decimal:2',
        'bayar'             => 'decimal:2',
        'kembalian'         => 'decimal:2',
        'tanggal'           => 'date',
        'bulan'             => 'integer',
        'tahun'             => 'integer',
        'is_weekend'        => 'boolean',
        'is_libur_nasional' => 'boolean',
        'is_ramadhan'       => 'boolean',
        'is_idul_fitri'     => 'boolean',
        'is_idul_adha'      => 'boolean',
        'is_tahun_baru'     => 'boolean',
    ];

    /**
     * Relasi ke TransaksiDetail (One to Many)
     */
    public function detail(): HasMany
    {
        return $this->hasMany(TransaksiDetail::class, 'transaksi_id');
    }
}
