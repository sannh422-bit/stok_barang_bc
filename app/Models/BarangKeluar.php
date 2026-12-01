<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BarangKeluar extends Model
{
    use HasFactory;

    protected $fillable = [
        'barang_id',
        'jumlah',
        'harga_jual',
        'jenis_transaksi',
        'tanggal',
        'keterangan',
    ];

    protected $casts = [
        'harga_jual' => 'decimal:2',
        'tanggal' => 'date',
    ];

    public function barang()
    {
        return $this->belongsTo(Barang::class);
    }

    public function pemasukan()
    {
        return $this->hasOne(Pemasukan::class);
    }
}
