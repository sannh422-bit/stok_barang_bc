<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengeluaran extends Model
{
    protected $fillable = [
        'barang_masuk_id',
        'jenis_pengeluaran',
        'nama_pengeluaran',
        'nominal',
        'tanggal',
        'keterangan',
    ];

    protected $casts = [
        'nominal' => 'decimal:2',
        'tanggal' => 'date',
    ];

    public function barangMasuk()
    {
        return $this->belongsTo(BarangMasuk::class);
    }
}
