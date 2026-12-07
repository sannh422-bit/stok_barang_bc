<?php

namespace App\Imports;

use App\Models\Barang;
use App\Models\Kategori;
use App\Models\Supplier;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Validator;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class BarangImport implements ToCollection, WithHeadingRow
{
    public $berhasil = 0;
    public $gagal = 0;
    public $errors = [];

    public function collection(Collection $rows)
    {
        foreach ($rows as $index => $row) {
            // Baris pertama setelah heading adalah baris Excel nomor 2.
            $barisExcel = $index + 2;

            $data = [
                'kode_barang' => trim((string) ($row['kode_barang'] ?? '')),
                'nama_barang' => trim((string) ($row['nama_barang'] ?? '')),
                'kategori' => trim((string) ($row['kategori'] ?? '')),
                'supplier' => trim((string) ($row['supplier'] ?? '')),
                'stok' => $row['stok'] ?? null,
                'satuan' => trim((string) ($row['satuan'] ?? '')),
                'harga_beli' => $row['harga_beli'] ?? null,
                'harga_jual' => $row['harga_jual'] ?? null,
            ];

            $validator = Validator::make($data, [
                'kode_barang' => 'required|string|max:255|unique:barangs,kode_barang',
                'nama_barang' => 'required|string|max:255',
                'kategori' => 'required|string',
                'supplier' => 'required|string',
                'stok' => 'required|integer|min:0',
                'satuan' => 'required|string|max:255',
                'harga_beli' => 'required|numeric|min:0',
                'harga_jual' => 'required|numeric|min:0',
            ]);

            $kategori = Kategori::whereRaw(
                'LOWER(nama_kategori) = ?',
                [mb_strtolower($data['kategori'])]
            )->first();

            $supplier = Supplier::whereRaw(
                'LOWER(nama_supplier) = ?',
                [mb_strtolower($data['supplier'])]
            )->first();

            if (!$kategori) {
                $validator->errors()->add(
                    'kategori',
                    'Kategori tidak ditemukan.'
                );
            }

            if (!$supplier) {
                $validator->errors()->add(
                    'supplier',
                    'Supplier tidak ditemukan.'
                );
            }

            if ($validator->fails()) {
                $this->gagal++;

                $this->errors[] = [
                    'baris' => $barisExcel,
                    'kode' => $data['kode_barang'] ?: '-',
                    'pesan' => implode(' ', $validator->errors()->all()),
                ];

                continue;
            }

            try {
                Barang::create([
                    'kode_barang' => $data['kode_barang'],
                    'nama_barang' => $data['nama_barang'],
                    'kategori_id' => $kategori->id,
                    'supplier_id' => $supplier->id,
                    'stok' => $data['stok'],
                    'satuan' => $data['satuan'],
                    'harga_beli' => $data['harga_beli'],
                    'harga_jual' => $data['harga_jual'],
                ]);

                $this->berhasil++;
            } catch (\Throwable $e) {
                $this->gagal++;

                $this->errors[] = [
                    'baris' => $barisExcel,
                    'kode' => $data['kode_barang'] ?: '-',
                    'pesan' => 'Gagal menyimpan data barang.',
                ];
            }
        }
    }
}
