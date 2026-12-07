<?php

namespace App\Exports;

use App\Models\Barang;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class BarangExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize
{
    /**
     * Mengambil seluruh data barang beserta kategori dan supplier.
     */
    public function collection()
    {
        return Barang::with(['kategori', 'supplier'])
            ->orderBy('id', 'asc')
            ->get();
    }

    /**
     * Judul kolom Excel.
     */
    public function headings(): array
    {
        return [
            'kode_barang',
            'nama_barang',
            'kategori',
            'supplier',
            'stok',
            'satuan',
            'harga_beli',
            'harga_jual',
        ];
    }

    /**
     * Mengubah data barang menjadi baris Excel.
     */
    public function map($barang): array
    {
        return [
            $barang->kode_barang,
            $barang->nama_barang,
            $barang->kategori->nama_kategori ?? '-',
            $barang->supplier->nama_supplier ?? '-',
            $barang->stok,
            $barang->satuan,
            $barang->harga_beli,
            $barang->harga_jual,
        ];
    }
}
