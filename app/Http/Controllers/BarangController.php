<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Kategori;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class BarangController extends Controller
{
    /**
     * Menampilkan daftar barang dengan search, filter, dan pagination.
     */
    public function index(Request $request)
    {
        $barangs = Barang::with(['kategori', 'supplier'])
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->search;

                $query->where(function ($q) use ($search) {
                    $q->where('kode_barang', 'like', "%{$search}%")
                      ->orWhere('nama_barang', 'like', "%{$search}%");
                });
            })
            ->when($request->filled('kategori_id'), function ($query) use ($request) {
                $query->where('kategori_id', $request->kategori_id);
            })
            ->when($request->filled('supplier_id'), function ($query) use ($request) {
                $query->where('supplier_id', $request->supplier_id);
            })
            ->orderBy('id', 'asc')
            ->paginate(10)
            ->withQueryString();

        $kategoris = Kategori::orderBy('nama_kategori')->get();
        $suppliers = Supplier::orderBy('nama_supplier')->get();

        return view('master.barang.index', compact(
            'barangs',
            'kategoris',
            'suppliers'
        ));
    }

    /**
     * Menampilkan form tambah barang.
     */
    public function create()
    {
        $kategoris = Kategori::orderBy('nama_kategori')->get();
        $suppliers = Supplier::orderBy('nama_supplier')->get();

        return view('master.barang.create', compact('kategoris', 'suppliers'));
    }

    /**
     * Menyimpan barang baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode_barang' => 'required|unique:barangs,kode_barang',
            'nama_barang' => 'required|max:100',
            'kategori_id' => 'required|exists:kategoris,id',
            'supplier_id' => 'required|exists:suppliers,id',
            'stok' => 'required|integer|min:0',
            'satuan' => 'required|max:30',
            'harga_beli' => 'required|numeric|min:0',
            'harga_jual' => 'required|numeric|min:0',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('gambar')) {
            $validated['gambar'] = $request->file('gambar')
                ->store('gambar-barang', 'public');
        }

        Barang::create($validated);

        return redirect()
            ->route('barang.index')
            ->with('success', 'Barang berhasil ditambahkan.');
    }

    /**
     * Menampilkan form edit barang.
     */
    public function edit(Barang $barang)
    {
        $kategoris = Kategori::orderBy('nama_kategori')->get();
        $suppliers = Supplier::orderBy('nama_supplier')->get();

        return view('master.barang.edit', compact(
            'barang',
            'kategoris',
            'suppliers'
        ));
    }

    /**
     * Update barang.
     */
    public function update(Request $request, Barang $barang)
    {
        $validated = $request->validate([
            'kode_barang' => 'required|unique:barangs,kode_barang,' . $barang->id,
            'nama_barang' => 'required|max:100',
            'kategori_id' => 'required|exists:kategoris,id',
            'supplier_id' => 'required|exists:suppliers,id',
            'stok' => 'required|integer|min:0',
            'satuan' => 'required|max:30',
            'harga_beli' => 'required|numeric|min:0',
            'harga_jual' => 'required|numeric|min:0',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('gambar')) {
            if ($barang->gambar) {
                Storage::disk('public')->delete($barang->gambar);
            }

            $validated['gambar'] = $request->file('gambar')
                ->store('gambar-barang', 'public');
        }

        $barang->update($validated);

        $page = max(1, (int) $request->input('page', 1));

        return redirect()
            ->route('barang.index', ['page' => $page])
            ->with('success', 'Barang berhasil diperbarui.');
    }

    /**
     * Memindahkan satu barang ke Sampah.
     */
    public function destroy(Barang $barang)
    {
        $barang->delete();

        return redirect()
            ->route('barang.index')
            ->with('success', 'Barang berhasil dipindahkan ke Sampah.');
    }

    /**
     * Memindahkan beberapa barang sekaligus ke Sampah.
     */
    public function bulkDestroy(Request $request)
    {
        $validated = $request->validate([
            'ids' => 'required|array|min:1',
            'ids.*' => 'required|integer|min:1|distinct',
        ], [
            'ids.required' => 'Pilih minimal satu barang.',
            'ids.min' => 'Pilih minimal satu barang.',
            'ids.*.distinct' => 'Ada barang yang dipilih lebih dari satu kali.',
        ]);

        $jumlahDipindahkan = 0;

        DB::transaction(function () use ($validated, &$jumlahDipindahkan) {
            $barangs = Barang::whereIn('id', $validated['ids'])
                ->lockForUpdate()
                ->get();

            if ($barangs->count() !== count($validated['ids'])) {
                throw ValidationException::withMessages([
                    'ids' => 'Ada barang yang tidak ditemukan atau sudah berada di Sampah. Muat ulang halaman.',
                ]);
            }

            foreach ($barangs as $barang) {
                // Soft delete: gambar tetap disimpan agar bisa dipulihkan.
                $barang->delete();
                $jumlahDipindahkan++;
            }
        });

        return redirect()
            ->route('barang.index')
            ->with('success', $jumlahDipindahkan . ' barang berhasil dipindahkan ke Sampah.');
    }
}
