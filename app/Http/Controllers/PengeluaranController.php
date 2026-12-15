<?php

namespace App\Http\Controllers;

use App\Models\Pengeluaran;
use Illuminate\Http\Request;

class PengeluaranController extends Controller
{
    /**
     * Menampilkan daftar pengeluaran.
     */
    public function index(Request $request)
    {
        $query = Pengeluaran::query();

        // Pencarian nama pengeluaran.
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where('nama_pengeluaran', 'like', '%' . $search . '%');
        }

        // Filter jenis pengeluaran.
        if ($request->filled('jenis_pengeluaran')) {
            $query->where(
                'jenis_pengeluaran',
                $request->jenis_pengeluaran
            );
        }

        // Filter tanggal mulai.
        if ($request->filled('tanggal_mulai')) {
            $query->whereDate('tanggal', '>=', $request->tanggal_mulai);
        }

        // Filter tanggal akhir.
        if ($request->filled('tanggal_akhir')) {
            $query->whereDate('tanggal', '<=', $request->tanggal_akhir);
        }

        $totalPengeluaran = (clone $query)->sum('nominal');

        $pengeluarans = $query
            ->latest('tanggal')
            ->paginate(10)
            ->withQueryString();

        return view('keuangan.pengeluaran.index', compact(
            'pengeluarans',
            'totalPengeluaran'
        ));
    }

    /**
     * Menampilkan form tambah pengeluaran.
     */
    public function create()
    {
        return view('keuangan.pengeluaran.create');
    }

    /**
     * Menyimpan pengeluaran operasional.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'jenis_pengeluaran' => 'required|in:operasional,lainnya',
            'nama_pengeluaran' => 'required|string|max:255',
            'nominal' => 'required|numeric|min:1',
            'tanggal' => 'required|date',
            'keterangan' => 'nullable|string|max:255',
        ]);

        // Pengeluaran manual tidak terhubung dengan Barang Masuk.
        $validated['barang_masuk_id'] = null;

        Pengeluaran::create($validated);

        return redirect()
            ->route('pengeluaran.index')
            ->with('success', 'Pengeluaran berhasil ditambahkan.');
    }

    /**
     * Menampilkan detail pengeluaran.
     */
    public function show(Pengeluaran $pengeluaran)
    {
        return redirect()->route('pengeluaran.index');
    }

    /**
     * Menampilkan form edit.
     */
    public function edit(Pengeluaran $pengeluaran)
    {
        // Pengeluaran dari Barang Masuk tidak boleh diedit manual.
        if ($pengeluaran->barang_masuk_id !== null) {
            return redirect()
                ->route('pengeluaran.index')
                ->with('error', 'Pengeluaran pembelian barang mengikuti transaksi Barang Masuk.');
        }

        return view(
            'keuangan.pengeluaran.edit',
            compact('pengeluaran')
        );
    }

    /**
     * Memperbarui pengeluaran operasional.
     */
    public function update(Request $request, Pengeluaran $pengeluaran)
    {
        if ($pengeluaran->barang_masuk_id !== null) {
            return redirect()
                ->route('pengeluaran.index')
                ->with('error', 'Pengeluaran pembelian barang tidak dapat diedit secara langsung.');
        }

        $validated = $request->validate([
            'jenis_pengeluaran' => 'required|in:operasional,lainnya',
            'nama_pengeluaran' => 'required|string|max:255',
            'nominal' => 'required|numeric|min:1',
            'tanggal' => 'required|date',
            'keterangan' => 'nullable|string|max:255',
        ]);

        $pengeluaran->update($validated);

        return redirect()
            ->route('pengeluaran.index')
            ->with('success', 'Pengeluaran berhasil diperbarui.');
    }

    /**
     * Memindahkan pengeluaran manual ke Sampah.
     */
    public function destroy(Pengeluaran $pengeluaran)
    {
        // Pengeluaran pembelian harus dikelola melalui Barang Masuk.
        if ($pengeluaran->barang_masuk_id !== null) {
            return redirect()
                ->route('pengeluaran.index')
                ->with('error', 'Pengeluaran pembelian barang harus dihapus melalui transaksi Barang Masuk.');
        }

        $pengeluaran->delete();

        return redirect()
            ->route('pengeluaran.index')
            ->with('success', 'Pengeluaran berhasil dipindahkan ke Sampah.');
    }
}
