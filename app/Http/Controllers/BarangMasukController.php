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

            $barangMasuk = BarangMasuk::create([
                'barang_id'  => $request->barang_id,
                'jumlah'     => $request->jumlah,
                'tanggal'    => $request->tanggal,
                'keterangan' => $request->keterangan,
            ]);

            $barang->increment('stok', $request->jumlah);

            $nominal = $request->jumlah * $barang->harga_beli;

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

            $barangLama->decrement('stok', $barangMasuk->jumlah);
            $barangBaru->increment('stok', $request->jumlah);

            $barangMasuk->update([
                'barang_id'  => $request->barang_id,
                'jumlah'     => $request->jumlah,
                'tanggal'    => $request->tanggal,
                'keterangan' => $request->keterangan,
            ]);

            $nominal = $request->jumlah * $barangBaru->harga_beli;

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
     * Pindahkan barang masuk dan pengeluaran otomatis ke Sampah.
     */
    public function destroy(BarangMasuk $barangMasuk)
    {
        DB::transaction(function () use ($barangMasuk) {
            $barang = Barang::withTrashed()
                ->whereKey($barangMasuk->barang_id)
                ->lockForUpdate()
                ->firstOrFail();

            // Kurangi stok sesuai transaksi.
            $barang->decrement('stok', $barangMasuk->jumlah);

            // Pindahkan pengeluaran otomatis ke Sampah.
            $barangMasuk->pengeluaran()->delete();

            // Pindahkan transaksi barang masuk ke Sampah.
            $barangMasuk->delete();
        });

        return redirect()
            ->route('barang-masuk.index')
            ->with('success', 'Data barang masuk berhasil dipindahkan ke Sampah.');
    }
}
