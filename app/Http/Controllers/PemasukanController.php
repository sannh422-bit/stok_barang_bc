<?php

namespace App\Http\Controllers;

use App\Models\Pemasukan;
use Illuminate\Http\Request;

class PemasukanController extends Controller
{
    /**
     * Menampilkan daftar pemasukan.
     */
    public function index(Request $request)
    {
        $query = Pemasukan::query();

        // Pencarian nama pemasukan.
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where('nama_pemasukan', 'like', '%' . $search . '%');
        }

        // Filter jenis pemasukan.
        if ($request->filled('jenis_pemasukan')) {
            $query->where(
                'jenis_pemasukan',
                $request->jenis_pemasukan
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

        $totalPemasukan = (clone $query)->sum('nominal');

        $pemasukans = $query
            ->latest('tanggal')
            ->paginate(10)
            ->withQueryString();

        return view('keuangan.pemasukan.index', compact(
            'pemasukans',
            'totalPemasukan'
        ));
    }

    /**
     * Menampilkan form tambah pemasukan.
     */
    public function create()
    {
        return view('keuangan.pemasukan.create');
    }

    /**
     * Menyimpan pemasukan manual.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'jenis_pemasukan' => 'required|in:lainnya',
            'nama_pemasukan' => 'required|string|max:255',
            'nominal' => 'required|numeric|min:1',
            'tanggal' => 'required|date',
            'keterangan' => 'nullable|string|max:255',
        ]);

        // Pemasukan manual tidak terhubung dengan Barang Keluar.
        $validated['barang_keluar_id'] = null;

        Pemasukan::create($validated);

        return redirect()
            ->route('pemasukan.index')
            ->with('success', 'Pemasukan berhasil ditambahkan.');
    }

    /**
     * Menampilkan detail pemasukan.
     */
    public function show(Pemasukan $pemasukan)
    {
        return redirect()->route('pemasukan.index');
    }

    /**
     * Menampilkan form edit pemasukan.
     */
    public function edit(Pemasukan $pemasukan)
    {
        // Pemasukan penjualan dikelola melalui Barang Keluar.
        if ($pemasukan->barang_keluar_id !== null) {
            return redirect()
                ->route('pemasukan.index')
                ->with('error', 'Pemasukan penjualan mengikuti transaksi Barang Keluar.');
        }

        return view(
            'keuangan.pemasukan.edit',
            compact('pemasukan')
        );
    }

    /**
     * Memperbarui pemasukan manual.
     */
    public function update(Request $request, Pemasukan $pemasukan)
    {
        if ($pemasukan->barang_keluar_id !== null) {
            return redirect()
                ->route('pemasukan.index')
                ->with('error', 'Pemasukan penjualan tidak dapat diedit secara langsung.');
        }

        $validated = $request->validate([
            'jenis_pemasukan' => 'required|in:lainnya',
            'nama_pemasukan' => 'required|string|max:255',
            'nominal' => 'required|numeric|min:1',
            'tanggal' => 'required|date',
            'keterangan' => 'nullable|string|max:255',
        ]);

        $pemasukan->update($validated);

        return redirect()
            ->route('pemasukan.index')
            ->with('success', 'Pemasukan berhasil diperbarui.');
    }

    /**
     * Memindahkan pemasukan manual ke Sampah.
     */
    public function destroy(Pemasukan $pemasukan)
    {
        // Pemasukan penjualan harus dihapus melalui Barang Keluar.
        if ($pemasukan->barang_keluar_id !== null) {
            return redirect()
                ->route('pemasukan.index')
                ->with('error', 'Pemasukan penjualan harus dihapus melalui transaksi Barang Keluar.');
        }

        $pemasukan->delete();

        return redirect()
            ->route('pemasukan.index')
            ->with('success', 'Pemasukan berhasil dipindahkan ke Sampah.');
    }
}
