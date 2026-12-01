<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\BarangMasuk;
use App\Models\BarangKeluar;
use App\Models\Kategori;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    /**
     * Laporan Barang Masuk
     */
    public function barangMasuk(Request $request)
    {
        $query = BarangMasuk::with('barang');

        if ($request->filled('search')) {
            $search = $request->search;

            $query->whereHas('barang', function ($q) use ($search) {
                $q->where('nama_barang', 'like', '%' . $search . '%');
            });
        }

        if ($request->filled('tanggal_mulai')) {
            $query->whereDate('tanggal', '>=', $request->tanggal_mulai);
        }

        if ($request->filled('tanggal_akhir')) {
            $query->whereDate('tanggal', '<=', $request->tanggal_akhir);
        }

        $semuaData = (clone $query)->get();

        $totalTransaksi = $semuaData->count();
        $totalJumlah = $semuaData->sum('jumlah');

        $barangMasuk = $query
            ->latest('tanggal')
            ->paginate(10)
            ->withQueryString();

        return view('laporan.barang-masuk', compact(
            'barangMasuk',
            'totalTransaksi',
            'totalJumlah'
        ));
    }

    /**
     * Laporan Barang Keluar
     */
    public function barangKeluar(Request $request)
    {
        $query = BarangKeluar::with('barang');

        if ($request->filled('search')) {
            $search = $request->search;

            $query->whereHas('barang', function ($q) use ($search) {
                $q->where('nama_barang', 'like', '%' . $search . '%');
            });
        }

        if ($request->filled('tanggal_mulai')) {
            $query->whereDate('tanggal', '>=', $request->tanggal_mulai);
        }

        if ($request->filled('tanggal_akhir')) {
            $query->whereDate('tanggal', '<=', $request->tanggal_akhir);
        }

        $semuaData = (clone $query)->get();

        $totalTransaksi = $semuaData->count();
        $totalJumlah = $semuaData->sum('jumlah');

        $barangKeluar = $query
            ->latest('tanggal')
            ->paginate(10)
            ->withQueryString();

        return view('laporan.barang-keluar', compact(
            'barangKeluar',
            'totalTransaksi',
            'totalJumlah'
        ));
    }

    /**
     * Laporan Stok
     */
    public function stok(Request $request)
    {
        $query = Barang::with(['kategori', 'supplier']);

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('kode_barang', 'like', '%' . $search . '%')
                    ->orWhere('nama_barang', 'like', '%' . $search . '%');
            });
        }

        if ($request->filled('kategori_id')) {
            $query->where('kategori_id', $request->kategori_id);
        }

        if ($request->filled('status')) {
            switch ($request->status) {
                case 'aman':
                    $query->where('stok', '>', 5);
                    break;

                case 'menipis':
                    $query->where('stok', '>', 0)
                        ->where('stok', '<=', 5);
                    break;

                case 'habis':
                    $query->where('stok', '<=', 0);
                    break;
            }
        }

        $semuaBarang = (clone $query)->get();

        $totalBarang = $semuaBarang->count();
        $totalStok = $semuaBarang->sum('stok');

        $stokAman = $semuaBarang
            ->where('stok', '>', 5)
            ->count();

        $stokMenipis = $semuaBarang
            ->where('stok', '>', 0)
            ->where('stok', '<=', 5)
            ->count();

        $stokHabis = $semuaBarang
            ->where('stok', '<=', 0)
            ->count();

        $barang = $query
            ->orderBy('nama_barang')
            ->paginate(10)
            ->withQueryString();

        $kategoris = Kategori::orderBy('nama_kategori')->get();

        return view('laporan.stok', compact(
            'barang',
            'kategoris',
            'totalBarang',
            'totalStok',
            'stokAman',
            'stokMenipis',
            'stokHabis'
        ));
    }

    /**
     * Laporan Pendapatan
     */
    public function pendapatan(Request $request)
    {
        // Hanya mengambil transaksi penjualan.
        $query = BarangKeluar::with('barang')
            ->where('jenis_transaksi', 'penjualan');

        // Pencarian berdasarkan nama barang.
        if ($request->filled('search')) {
            $search = $request->search;

            $query->whereHas('barang', function ($q) use ($search) {
                $q->where('nama_barang', 'like', '%' . $search . '%');
            });
        }

        // Filter tanggal mulai.
        if ($request->filled('tanggal_mulai')) {
            $query->whereDate('tanggal', '>=', $request->tanggal_mulai);
        }

        // Filter tanggal akhir.
        if ($request->filled('tanggal_akhir')) {
            $query->whereDate('tanggal', '<=', $request->tanggal_akhir);
        }

        // Hitung total seluruh transaksi penjualan hasil filter.
        $semuaData = (clone $query)->get();

        $totalTransaksi = $semuaData->count();
        $totalJumlah = $semuaData->sum('jumlah');

        $totalPendapatan = $semuaData->sum(function ($item) {
            if (!$item->barang) {
                return 0;
            }

            return $item->jumlah * $item->barang->harga_jual;
        });

        // Tampilkan maksimal 10 data per halaman.
        $barangKeluar = $query
            ->latest('tanggal')
            ->paginate(10)
            ->withQueryString();

        return view('laporan.pendapatan', compact(
            'barangKeluar',
            'totalTransaksi',
            'totalJumlah',
            'totalPendapatan'
        ));
    }
}
