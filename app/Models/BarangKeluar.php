<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class BarangKeluar extends Model
{
    use HasFactory, SoftDeletes;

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
        return $this->belongsTo(Barang::class)->withTrashed();
    }

    public function pemasukan()
    {
        return $this->hasOne(Pemasukan::class)->withTrashed();
    }
}
