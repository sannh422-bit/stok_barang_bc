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

            if (!$barangLama || !$barangBaru) {
                throw ValidationException::withMessages([
                    'barang_id' => 'Barang tidak ditemukan atau sudah dipindahkan ke Sampah.',
                ]);
            }

            $barangLama->increment('stok', $barangRusak->jumlah);

            if ($request->jumlah > $barangBaru->fresh()->stok) {
                throw ValidationException::withMessages([
                    'jumlah' => 'Jumlah barang rusak melebihi stok tersedia.',
                ]);
            }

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
     * Memindahkan satu data barang rusak ke Sampah.
     */
    public function destroy(BarangRusak $barangRusak)
    {
        DB::transaction(function () use ($barangRusak) {
            $barang = Barang::withTrashed()
                ->whereKey($barangRusak->barang_id)
                ->lockForUpdate()
                ->firstOrFail();

            $barang->increment('stok', $barangRusak->jumlah);

            $barangRusak->delete();
        });

        return redirect()
            ->route('barang-rusak.index')
            ->with('success', 'Data barang rusak berhasil dipindahkan ke Sampah.');
    }

    /**
     * Memindahkan beberapa data barang rusak ke Sampah.
     */
    public function bulkDestroy(Request $request)
    {
        $validated = $request->validate([
            'ids'   => 'required|array|min:1',
            'ids.*' => 'required|integer|distinct',
        ], [
            'ids.required' => 'Pilih minimal satu data barang rusak.',
            'ids.min'      => 'Pilih minimal satu data barang rusak.',
        ]);

        $jumlahDipindahkan = 0;

        DB::transaction(function () use ($validated, &$jumlahDipindahkan) {
            $barangRusaks = BarangRusak::whereIn('id', $validated['ids'])
                ->orderBy('id')
                ->lockForUpdate()
                ->get();

            if ($barangRusaks->count() !== count($validated['ids'])) {
                throw ValidationException::withMessages([
                    'ids' => 'Sebagian data tidak ditemukan atau sudah berada di Sampah. Muat ulang halaman.',
                ]);
            }

            $barangIds = $barangRusaks
                ->pluck('barang_id')
                ->unique()
                ->sort()
                ->values();

            $barangs = Barang::withTrashed()
                ->whereIn('id', $barangIds)
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            foreach ($barangRusaks as $rusak) {
                $barang = $barangs->get($rusak->barang_id);

                if (!$barang) {
                    throw ValidationException::withMessages([
                        'ids' => 'Barang terkait tidak ditemukan. Tidak ada data yang dipindahkan.',
                    ]);
                }

                // Kembalikan stok barang.
                $barang->increment('stok', $rusak->jumlah);

                // Pindahkan catatan barang rusak ke Sampah.
                $rusak->delete();

                $jumlahDipindahkan++;
            }
        });

        return redirect()
            ->route('barang-rusak.index')
            ->with('success', $jumlahDipindahkan . ' data barang rusak berhasil dipindahkan ke Sampah.');
    }
}
