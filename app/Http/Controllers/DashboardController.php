<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Kategori;
use App\Models\Supplier;
use App\Models\BarangMasuk;
use App\Models\BarangKeluar;
use App\Models\Modal;
use App\Models\Pengeluaran;
use App\Models\Pemasukan;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // ===========================
        // CARD STATISTIK BARANG
        // ===========================

        $totalBarang = Barang::count();
        $totalKategori = Kategori::count();
        $totalSupplier = Supplier::count();
        $totalStok = Barang::sum('stok');

        // ===========================
        // BARANG MASUK / KELUAR HARI INI
        // ===========================

        $barangMasukHariIni = BarangMasuk::whereDate(
            'tanggal',
            Carbon::today()
        )->sum('jumlah');

        $barangKeluarHariIni = BarangKeluar::whereDate(
            'tanggal',
            Carbon::today()
        )->sum('jumlah');

        // ===========================
        // DATA KEUANGAN
        // ===========================

        $totalModal = Modal::sum('nominal');

        // Mengambil seluruh pemasukan,
        // termasuk pemasukan penjualan otomatis.
        $totalPemasukan = Pemasukan::sum('nominal');

        // Mengambil seluruh pengeluaran,
        // termasuk pembelian barang otomatis.
        $totalPengeluaran = Pengeluaran::sum('nominal');

        // Modal tidak dihitung sebagai pendapatan.
        $labaRugi = $totalPemasukan - $totalPengeluaran;

        // Mempertahankan variabel lama yang digunakan view.
        $totalPendapatan = $totalPemasukan;

        // ===========================
        // STOK MENIPIS
        // ===========================

        $stokMenipis = Barang::where('stok', '<=', 5)
            ->orderBy('stok')
            ->take(5)
            ->get();

        // ===========================
        // GRAFIK TRANSAKSI HARIAN
        // ===========================

        $labelHarian = [];
        $grafikMasuk = [];
        $grafikKeluar = [];

        for ($i = 6; $i >= 0; $i--) {
            $tanggal = Carbon::today()->subDays($i);

            $labelHarian[] = $tanggal->format('d M');

            $grafikMasuk[] = BarangMasuk::whereDate(
                'tanggal',
                $tanggal
            )->sum('jumlah');

            $grafikKeluar[] = BarangKeluar::whereDate(
                'tanggal',
                $tanggal
            )->sum('jumlah');
        }

        // ===========================
        // GRAFIK TRANSAKSI BULANAN
        // ===========================

        $labelBulanan = [];
        $masukBulanan = [];
        $keluarBulanan = [];

        // ===========================
        // GRAFIK KEUANGAN BULANAN
        // ===========================

        $pemasukanBulanan = [];
        $pengeluaranBulanan = [];

        $tahunSekarang = now()->year;

        for ($i = 1; $i <= 12; $i++) {
            $labelBulanan[] = Carbon::create()
                ->month($i)
                ->translatedFormat('M');

            $masukBulanan[] = BarangMasuk::whereMonth('tanggal', $i)
                ->whereYear('tanggal', $tahunSekarang)
                ->sum('jumlah');

            $keluarBulanan[] = BarangKeluar::whereMonth('tanggal', $i)
                ->whereYear('tanggal', $tahunSekarang)
                ->sum('jumlah');

            $pemasukanBulanan[] = Pemasukan::whereMonth('tanggal', $i)
                ->whereYear('tanggal', $tahunSekarang)
                ->sum('nominal');

            $pengeluaranBulanan[] = Pengeluaran::whereMonth('tanggal', $i)
                ->whereYear('tanggal', $tahunSekarang)
                ->sum('nominal');
        }

        // ===========================
        // BARANG TERLARIS
        // HANYA TRANSAKSI PENJUALAN
        // ===========================

        $barangTerlaris = BarangKeluar::where(
                'jenis_transaksi',
                'penjualan'
            )
            ->selectRaw('barang_id, SUM(jumlah) as total_keluar')
            ->with('barang')
            ->groupBy('barang_id')
            ->orderByDesc('total_keluar')
            ->take(5)
            ->get();

        // ===========================
        // AKTIVITAS TERBARU
        // ===========================

        $aktivitasMasuk = BarangMasuk::with('barang')
            ->get()
            ->map(function ($item) {
                return (object) [
                    'jenis' => 'Masuk',
                    'barang' => $item->barang,
                    'jumlah' => $item->jumlah,
                    'tanggal' => $item->tanggal,
                    'created_at' => $item->created_at,
                ];
            })
            ->all();

        $aktivitasKeluar = BarangKeluar::with('barang')
            ->get()
            ->map(function ($item) {
                return (object) [
                    'jenis' => 'Keluar',
                    'barang' => $item->barang,
                    'jumlah' => $item->jumlah,
                    'tanggal' => $item->tanggal,
                    'created_at' => $item->created_at,
                ];
            })
            ->all();

        $aktivitasTerbaru = collect(
            array_merge($aktivitasMasuk, $aktivitasKeluar)
        )
            ->sortByDesc('created_at')
            ->take(10);

        return view('dashboard.index', compact(
            'totalBarang',
            'totalKategori',
            'totalSupplier',
            'totalStok',
            'barangMasukHariIni',
            'barangKeluarHariIni',
            'totalPendapatan',
            'totalModal',
            'totalPemasukan',
            'totalPengeluaran',
            'labaRugi',
            'stokMenipis',
            'labelHarian',
            'grafikMasuk',
            'grafikKeluar',
            'labelBulanan',
            'masukBulanan',
            'keluarBulanan',
            'pemasukanBulanan',
            'pengeluaranBulanan',
            'barangTerlaris',
            'aktivitasTerbaru'
        ));
    }

    /**
     * Halaman Pendapatan Dashboard
     */
    public function pendapatan()
    {
        $pendapatan = BarangKeluar::with('barang')
            ->where('jenis_transaksi', 'penjualan')
            ->latest('tanggal')
            ->get();

        $totalPendapatan = BarangKeluar::where(
                'jenis_transaksi',
                'penjualan'
            )
            ->join(
                'barangs',
                'barang_keluars.barang_id',
                '=',
                'barangs.id'
            )
            ->select(
                DB::raw(
                    'SUM(barang_keluars.jumlah * barangs.harga_jual) as total'
                )
            )
            ->value('total');

        return view('dashboard.pendapatan', compact(
            'pendapatan',
            'totalPendapatan'
        ));
    }
}
