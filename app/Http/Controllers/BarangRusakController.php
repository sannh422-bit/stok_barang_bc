<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\BarangRusak;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class BarangRusakController extends Controller
{
    /**
     * Menampilkan daftar barang rusak.
     */
    public function index(Request $request)
    {
        $query = BarangRusak::with('barang');

        // Pencarian nama barang.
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

        $barangRusaks = $query
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view(
            'transaksi.barang_rusak.index',
            compact('barangRusaks')
        );
    }

    /**
     * Menampilkan form tambah.
     */
    public function create()
    {
        $barangs = Barang::orderBy('nama_barang')->get();

        return view(
            'transaksi.barang_rusak.create',
            compact('barangs')
        );
    }

    /**
     * Menyimpan data barang rusak.
     */
    public function store(Request $request)
    {
        $request->validate([
            'barang_id' => 'required|exists:barangs,id',
            'jumlah' => 'required|integer|min:1',
            'tanggal' => 'required|date',
            'keterangan' => 'nullable|max:255',
        ]);

        DB::transaction(function () use ($request) {
            $barang = Barang::whereKey($request->barang_id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($barang->stok < $request->jumlah) {
                throw ValidationException::withMessages([
                    'jumlah' => 'Jumlah barang rusak melebihi stok tersedia.',
                ]);
            }

            BarangRusak::create([
                'barang_id' => $request->barang_id,
                'jumlah' => $request->jumlah,
                'tanggal' => $request->tanggal,
                'keterangan' => $request->keterangan,
            ]);

            $barang->decrement('stok', $request->jumlah);
        });

        return redirect()
            ->route('barang-rusak.index')
            ->with('success', 'Data barang rusak berhasil ditambahkan.');
    }

    /**
     * Menampilkan form edit.
     */
    public function edit(BarangRusak $barangRusak)
    {
        $barangs = Barang::orderBy('nama_barang')->get();

        return view(
            'transaksi.barang_rusak.edit',
            compact('barangRusak', 'barangs')
        );
    }

    /**
     * Memperbarui data barang rusak.
     */
    public function update(Request $request, BarangRusak $barangRusak)
    {
        $request->validate([
            'barang_id' => 'required|exists:barangs,id',
            'jumlah' => 'required|integer|min:1',
            'tanggal' => 'required|date',
            'keterangan' => 'nullable|max:255',
        ]);

        DB::transaction(function () use ($request, $barangRusak) {
            $ids = collect([
                $barangRusak->barang_id,
                (int) $request->barang_id,
            ])->unique()->sort()->values();

            $barangs = Barang::whereIn('id', $ids)
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            $barangLama = $barangs->get($barangRusak->barang_id);
            $barangBaru = $barangs->get((int) $request->barang_id);

            // Kembalikan stok dari catatan lama.
            $barangLama->increment('stok', $barangRusak->jumlah);

            // Periksa stok setelah pengembalian.
            if ($request->jumlah > $barangBaru->fresh()->stok) {
                throw ValidationException::withMessages([
                    'jumlah' => 'Jumlah barang rusak melebihi stok tersedia.',
                ]);
            }

            // Kurangi stok sesuai data baru.
            $barangBaru->decrement('stok', $request->jumlah);

            $barangRusak->update([
                'barang_id' => $request->barang_id,
                'jumlah' => $request->jumlah,
                'tanggal' => $request->tanggal,
                'keterangan' => $request->keterangan,
            ]);
        });

        return redirect()
            ->route('barang-rusak.index')
            ->with('success', 'Data barang rusak berhasil diperbarui.');
    }

    /**
     * Menghapus data barang rusak.
     */
    public function destroy(BarangRusak $barangRusak)
    {
        DB::transaction(function () use ($barangRusak) {
            $barang = Barang::whereKey($barangRusak->barang_id)
                ->lockForUpdate()
                ->firstOrFail();

            // Kembalikan stok karena catatan kerusakan dihapus.
            $barang->increment('stok', $barangRusak->jumlah);

            $barangRusak->delete();
        });

        return redirect()
            ->route('barang-rusak.index')
            ->with('success', 'Data barang rusak berhasil dihapus.');
    }
}
