<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\BarangKeluar;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class BarangKeluarController extends Controller
{
    /**
     * Menampilkan daftar barang keluar.
     */
    public function index(Request $request)
    {
        $query = BarangKeluar::with('barang');

        if ($request->filled('search')) {
            $search = $request->search;

            $query->whereHas('barang', function ($q) use ($search) {
                $q->where('nama_barang', 'like', '%' . $search . '%');
            });
        }

        if ($request->filled('jenis_transaksi')) {
            $query->where('jenis_transaksi', $request->jenis_transaksi);
        }

        if ($request->filled('tanggal_mulai')) {
            $query->whereDate('tanggal', '>=', $request->tanggal_mulai);
        }

        if ($request->filled('tanggal_akhir')) {
            $query->whereDate('tanggal', '<=', $request->tanggal_akhir);
        }

        $barangKeluars = $query
            ->orderBy('id', 'asc')
            ->paginate(10)
            ->withQueryString();

        return view('transaksi.barang_keluar.index', compact('barangKeluars'));
    }

    /**
     * Menampilkan form tambah barang keluar.
     */
    public function create()
    {
        $barangs = Barang::orderBy('nama_barang')->get();

        return view('transaksi.barang_keluar.create', compact('barangs'));
    }

    /**
     * Simpan barang keluar.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'barang_id'       => 'required|exists:barangs,id',
            'jumlah'          => 'required|integer|min:1',
            'jenis_transaksi' => 'required|in:penjualan,internal,lainnya',
            'tanggal'         => 'required|date',
            'keterangan'      => 'nullable|max:255',
        ]);

        DB::transaction(function () use ($validated) {
            $barang = Barang::whereKey($validated['barang_id'])
                ->lockForUpdate()
                ->firstOrFail();

            if ($validated['jumlah'] > $barang->stok) {
                throw ValidationException::withMessages([
                    'jumlah' => 'Stok barang tidak mencukupi.',
                ]);
            }

            $barangKeluar = BarangKeluar::create([
                'barang_id'       => $validated['barang_id'],
                'jumlah'          => $validated['jumlah'],
                'harga_jual'      => $barang->harga_jual,
                'jenis_transaksi' => $validated['jenis_transaksi'],
                'tanggal'         => $validated['tanggal'],
                'keterangan'      => $validated['keterangan'] ?? null,
            ]);

            $barang->decrement('stok', $validated['jumlah']);

            if ($validated['jenis_transaksi'] === 'penjualan') {
                $barangKeluar->pemasukan()->create([
                    'jenis_pemasukan' => 'penjualan',
                    'nama_pemasukan'  => 'Penjualan: ' . $barang->nama_barang,
                    'nominal'         => $validated['jumlah'] * $barang->harga_jual,
                    'tanggal'         => $validated['tanggal'],
                    'keterangan'      => $validated['keterangan'] ?? null,
                ]);
            }
        });

        return redirect()
            ->route('barang-keluar.index')
            ->with('success', 'Barang keluar berhasil ditambahkan.');
    }

    /**
     * Form edit.
     */
    public function edit(BarangKeluar $barangKeluar)
    {
        $barangs = Barang::orderBy('nama_barang')->get();

        return view(
            'transaksi.barang_keluar.edit',
            compact('barangKeluar', 'barangs')
        );
    }

    /**
     * Update barang keluar.
     */
    public function update(Request $request, BarangKeluar $barangKeluar)
    {
        $validated = $request->validate([
            'barang_id'       => 'required|exists:barangs,id',
            'jumlah'          => 'required|integer|min:1',
            'jenis_transaksi' => 'required|in:penjualan,internal,lainnya',
            'tanggal'         => 'required|date',
            'keterangan'      => 'nullable|max:255',
        ]);

        DB::transaction(function () use ($validated, $barangKeluar) {
            $ids = collect([
                $barangKeluar->barang_id,
                (int) $validated['barang_id'],
            ])->unique()->sort()->values();

            $barangs = Barang::whereIn('id', $ids)
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            $barangLama = $barangs->get($barangKeluar->barang_id);
            $barangBaru = $barangs->get((int) $validated['barang_id']);

            if (!$barangLama || !$barangBaru) {
                throw ValidationException::withMessages([
                    'barang_id' => 'Barang tidak ditemukan atau sudah dipindahkan ke Sampah.',
                ]);
            }

            $barangLama->increment('stok', $barangKeluar->jumlah);

            if ($validated['jumlah'] > $barangBaru->fresh()->stok) {
                throw ValidationException::withMessages([
                    'jumlah' => 'Stok barang tidak mencukupi.',
                ]);
            }

            $barangBaru->decrement('stok', $validated['jumlah']);

            $barangKeluar->update([
                'barang_id'       => $validated['barang_id'],
                'jumlah'          => $validated['jumlah'],
                'harga_jual'      => $barangBaru->harga_jual,
                'jenis_transaksi' => $validated['jenis_transaksi'],
                'tanggal'         => $validated['tanggal'],
                'keterangan'      => $validated['keterangan'] ?? null,
            ]);

            if ($validated['jenis_transaksi'] === 'penjualan') {
                $dataPemasukan = [
                    'jenis_pemasukan' => 'penjualan',
                    'nama_pemasukan'  => 'Penjualan: ' . $barangBaru->nama_barang,
                    'nominal'         => $validated['jumlah'] * $barangBaru->harga_jual,
                    'tanggal'         => $validated['tanggal'],
                    'keterangan'      => $validated['keterangan'] ?? null,
                ];

                $pemasukan = $barangKeluar->pemasukan()->first();

                if ($pemasukan) {
                    if ($pemasukan->trashed()) {
                        $pemasukan->restore();
                    }

                    $pemasukan->update($dataPemasukan);
                } else {
                    $barangKeluar->pemasukan()->create($dataPemasukan);
                }
            } else {
                $barangKeluar->pemasukan()->delete();
            }
        });

        return redirect()
            ->route('barang-keluar.index')
            ->with('success', 'Data berhasil diperbarui.');
    }

    /**
     * Pindahkan satu barang keluar dan pemasukan otomatis ke Sampah.
     */
    public function destroy(BarangKeluar $barangKeluar)
    {
        DB::transaction(function () use ($barangKeluar) {
            $barang = Barang::withTrashed()
                ->whereKey($barangKeluar->barang_id)
                ->lockForUpdate()
                ->firstOrFail();

            $barang->increment('stok', $barangKeluar->jumlah);

            $barangKeluar->pemasukan()->delete();

            $barangKeluar->delete();
        });

        return redirect()
            ->route('barang-keluar.index')
            ->with('success', 'Data barang keluar berhasil dipindahkan ke Sampah.');
    }

    /**
     * Pindahkan beberapa barang keluar dan pemasukan otomatis ke Sampah.
     */
    public function bulkDestroy(Request $request)
    {
        $validated = $request->validate([
            'ids'   => 'required|array|min:1',
            'ids.*' => 'required|integer|distinct',
        ], [
            'ids.required' => 'Pilih minimal satu data barang keluar.',
            'ids.min'      => 'Pilih minimal satu data barang keluar.',
        ]);

        $jumlahDipindahkan = 0;

        DB::transaction(function () use ($validated, &$jumlahDipindahkan) {
            $barangKeluars = BarangKeluar::whereIn('id', $validated['ids'])
                ->orderBy('id')
                ->lockForUpdate()
                ->get();

            if ($barangKeluars->count() !== count($validated['ids'])) {
                throw ValidationException::withMessages([
                    'ids' => 'Sebagian data tidak ditemukan atau sudah berada di Sampah. Muat ulang halaman.',
                ]);
            }

            $barangIds = $barangKeluars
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

            foreach ($barangKeluars as $keluar) {
                $barang = $barangs->get($keluar->barang_id);

                if (!$barang) {
                    throw ValidationException::withMessages([
                        'ids' => 'Barang terkait tidak ditemukan. Tidak ada data yang dipindahkan.',
                    ]);
                }

                // Kembalikan stok barang.
                $barang->increment('stok', $keluar->jumlah);

                // Pindahkan pemasukan otomatis ke Sampah.
                $keluar->pemasukan()->delete();

                // Pindahkan transaksi ke Sampah.
                $keluar->delete();

                $jumlahDipindahkan++;
            }
        });

        return redirect()
            ->route('barang-keluar.index')
            ->with('success', $jumlahDipindahkan . ' data barang keluar berhasil dipindahkan ke Sampah.');
    }
}
