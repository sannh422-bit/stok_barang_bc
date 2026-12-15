<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Pemasukan extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'barang_keluar_id',
        'jenis_pemasukan',
        'nama_pemasukan',
        'nominal',
        'tanggal',
        'keterangan',
    ];

    protected $casts = [
        'nominal' => 'decimal:2',
        'tanggal' => 'date',
    ];

    public function barangKeluar()
    {
        return $this->belongsTo(BarangKeluar::class)->withTrashed();
    }
}