<?php

namespace App\Imports;

use App\Models\Barang;
use App\Models\Kategori;
use App\Models\Supplier;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Http\File;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Throwable;

class BarangImport implements ToCollection, WithHeadingRow
{
    public $berhasil = 0;
    public $gagal = 0;
    public $gambarTerpasang = 0;
    public $gambarTidakDitemukan = 0;
    public $errors = [];

    protected array $gambarMap = [];

    public function __construct(array $gambarMap = [])
    {
        $this->gambarMap = $gambarMap;
    }

    public function collection(Collection $rows)
    {
        foreach ($rows as $index => $row) {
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

            $gambarPath = null;
            $kodeGambar = mb_strtolower($data['kode_barang']);

            $fileGambar = $this->gambarMap[$kodeGambar] ?? null;

            try {
                // Simpan gambar jika ditemukan di dalam ZIP.
                if ($fileGambar && is_file($fileGambar)) {
                    $extension = strtolower(
                        pathinfo($fileGambar, PATHINFO_EXTENSION)
                    );

                    $namaFile = Str::slug($data['kode_barang'])
                        . '_'
                        . Str::random(10)
                        . '.'
                        . $extension;

                    $gambarPath = Storage::disk('public')->putFileAs(
                        'gambar-barang',
                        new File($fileGambar),
                        $namaFile
                    );

                    if (!$gambarPath) {
                        throw new \RuntimeException('Gagal menyimpan gambar.');
                    }
                }

                Barang::create([
                    'kode_barang' => $data['kode_barang'],
                    'nama_barang' => $data['nama_barang'],
                    'kategori_id' => $kategori->id,
                    'supplier_id' => $supplier->id,
                    'stok' => $data['stok'],
                    'satuan' => $data['satuan'],
                    'harga_beli' => $data['harga_beli'],
                    'harga_jual' => $data['harga_jual'],
                    'gambar' => $gambarPath,
                ]);

                $this->berhasil++;

                if ($gambarPath) {
                    $this->gambarTerpasang++;
                } else {
                    $this->gambarTidakDitemukan++;
                }
            } catch (Throwable $e) {
                // Hapus file jika penyimpanan data barang gagal.
                if ($gambarPath) {
                    Storage::disk('public')->delete($gambarPath);
                }

                $this->gagal++;

                $this->errors[] = [
                    'baris' => $barisExcel,
                    'kode' => $data['kode_barang'] ?: '-',
                    'pesan' => 'Gagal menyimpan data barang atau gambarnya.',
                ];
            }
        }
    }
}
