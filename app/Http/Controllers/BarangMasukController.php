<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\BarangMasuk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BarangMasukController extends Controller
{
    /**
     * Menampilkan daftar barang masuk.
     */
    public function index(Request $request)
    {
        $query = BarangMasuk::with('barang');

        // Pencarian berdasarkan nama barang
        if ($request->filled('search')) {
            $search = $request->search;

            $query->whereHas('barang', function ($q) use ($search) {
                $q->where('nama_barang', 'like', '%' . $search . '%');
            });
        }

        // Filter tanggal mulai
        if ($request->filled('tanggal_mulai')) {
            $query->whereDate('tanggal', '>=', $request->tanggal_mulai);
        }

        // Filter tanggal akhir
        if ($request->filled('tanggal_akhir')) {
            $query->whereDate('tanggal', '<=', $request->tanggal_akhir);
        }

        $barangMasuks = $query
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('transaksi.barang_masuk.index', compact('barangMasuks'));
    }

    /**
     * Menampilkan form tambah.
     */
    public function create()
    {
        $barangs = Barang::orderBy('nama_barang')->get();

        return view('transaksi.barang_masuk.create', compact('barangs'));
    }

    /**
     * Simpan data barang masuk dan catat pengeluaran otomatis.
     */
    public function store(Request $request)
    {
        $request->validate([
            'barang_id'  => 'required|exists:barangs,id',
            'jumlah'     => 'required|integer|min:1',
            'tanggal'    => 'required|date',
            'keterangan' => 'nullable|max:255',
        ]);

        DB::transaction(function () use ($request) {

            $barang = Barang::whereKey($request->barang_id)
                ->lockForUpdate()
                ->firstOrFail();

            // Simpan transaksi barang masuk
            $barangMasuk = BarangMasuk::create([
                'barang_id'  => $request->barang_id,
                'jumlah'     => $request->jumlah,
                'tanggal'    => $request->tanggal,
                'keterangan' => $request->keterangan,
            ]);

            // Tambahkan stok
            $barang->increment('stok', $request->jumlah);

            // Hitung total pengeluaran pembelian barang
            $nominal = $request->jumlah * $barang->harga_beli;

            // Catat pengeluaran secara otomatis
            $barangMasuk->pengeluaran()->create([
                'jenis_pengeluaran' => 'pembelian_barang',
                'nama_pengeluaran'  => 'Pembelian Barang: ' . $barang->nama_barang,
                'nominal'           => $nominal,
                'tanggal'           => $request->tanggal,
                'keterangan'        => $request->keterangan,
            ]);
        });

        return redirect()
            ->route('barang-masuk.index')
            ->with('success', 'Barang masuk berhasil ditambahkan.');
    }

    /**
     * Edit.
     */
    public function edit(BarangMasuk $barangMasuk)
    {
        $barangs = Barang::orderBy('nama_barang')->get();

        return view(
            'transaksi.barang_masuk.edit',
            compact('barangMasuk', 'barangs')
        );
    }

    /**
     * Update barang masuk dan nominal pengeluaran.
     */
    public function update(Request $request, BarangMasuk $barangMasuk)
    {
        $request->validate([
            'barang_id'  => 'required|exists:barangs,id',
            'jumlah'     => 'required|integer|min:1',
            'tanggal'    => 'required|date',
            'keterangan' => 'nullable|max:255',
        ]);

        DB::transaction(function () use ($request, $barangMasuk) {

            $barangLama = Barang::whereKey($barangMasuk->barang_id)
                ->lockForUpdate()
                ->firstOrFail();

            $barangBaru = Barang::whereKey($request->barang_id)
                ->lockForUpdate()
                ->firstOrFail();

            // Kembalikan stok dari transaksi lama
            $barangLama->decrement('stok', $barangMasuk->jumlah);

            // Tambahkan stok berdasarkan transaksi baru
            $barangBaru->increment('stok', $request->jumlah);

            // Perbarui transaksi barang masuk
            $barangMasuk->update([
                'barang_id'  => $request->barang_id,
                'jumlah'     => $request->jumlah,
                'tanggal'    => $request->tanggal,
                'keterangan' => $request->keterangan,
            ]);

            // Hitung ulang nominal pengeluaran
            $nominal = $request->jumlah * $barangBaru->harga_beli;

            // Perbarui catatan pengeluaran terkait
            $barangMasuk->pengeluaran()->updateOrCreate(
                [],
                [
                    'jenis_pengeluaran' => 'pembelian_barang',
                    'nama_pengeluaran'  => 'Pembelian Barang: ' . $barangBaru->nama_barang,
                    'nominal'           => $nominal,
                    'tanggal'           => $request->tanggal,
                    'keterangan'        => $request->keterangan,
                ]
            );
        });

        return redirect()
            ->route('barang-masuk.index')
            ->with('success', 'Data berhasil diperbarui.');
    }

    /**
     * Hapus barang masuk dan catatan pengeluarannya.
     */
    public function destroy(BarangMasuk $barangMasuk)
    {
        DB::transaction(function () use ($barangMasuk) {

            $barang = Barang::whereKey($barangMasuk->barang_id)
                ->lockForUpdate()
                ->firstOrFail();

            // Kurangi stok sesuai transaksi yang dihapus
            $barang->decrement('stok', $barangMasuk->jumlah);

            // Hapus catatan pengeluaran terkait
            $barangMasuk->pengeluaran()->delete();

            // Hapus transaksi barang masuk
            $barangMasuk->delete();
        });

        return redirect()
            ->route('barang-masuk.index')
            ->with('success', 'Data berhasil dihapus.');
    }
}
