<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class KategoriController extends Controller
{
    /**
     * Menampilkan daftar kategori.
     */
    public function index(Request $request)
    {
        $query = Kategori::query();

        if ($request->filled('search')) {
            $query->where('nama_kategori', 'like', '%' . $request->search . '%');
        }

        $kategoris = $query
            ->orderBy('id', 'asc')
            ->paginate(10)
            ->withQueryString();

        return view('master.kategori.index', compact('kategoris'));
    }

    /**
     * Menampilkan form tambah kategori.
     */
    public function create()
    {
        return view('master.kategori.create');
    }

    /**
     * Menyimpan data kategori.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_kategori' => 'required|max:100|unique:kategoris,nama_kategori',
            'deskripsi' => 'nullable',
        ]);

        Kategori::create([
            'nama_kategori' => $request->nama_kategori,
            'deskripsi' => $request->deskripsi,
        ]);

        return redirect()
            ->route('kategori.index')
            ->with('success', 'Kategori berhasil ditambahkan.');
    }

    /**
     * Menampilkan detail kategori.
     */
    public function show(Kategori $kategori)
    {
        //
    }

    /**
     * Menampilkan form edit kategori.
     */
    public function edit(Kategori $kategori)
    {
        return view('master.kategori.edit', compact('kategori'));
    }

    /**
     * Update data kategori.
     */
    public function update(Request $request, Kategori $kategori)
    {
        $request->validate([
            'nama_kategori' => 'required|max:100|unique:kategoris,nama_kategori,' . $kategori->id,
            'deskripsi' => 'nullable',
        ]);

        $kategori->update([
            'nama_kategori' => $request->nama_kategori,
            'deskripsi' => $request->deskripsi,
        ]);

        return redirect()
            ->route('kategori.index')
            ->with('success', 'Kategori berhasil diubah.');
    }

    /**
     * Memindahkan satu kategori ke Sampah.
     */
    public function destroy(Kategori $kategori)
    {
        $barangTerkait = Barang::withTrashed()
            ->where('kategori_id', $kategori->id)
            ->exists();

        if ($barangTerkait) {
            return redirect()
                ->route('kategori.index')
                ->with('error', 'Kategori tidak dapat dihapus karena masih digunakan oleh data barang.');
        }

        $kategori->delete();

        return redirect()
            ->route('kategori.index')
            ->with('success', 'Kategori berhasil dipindahkan ke Sampah.');
    }

    /**
     * Memindahkan beberapa kategori ke Sampah.
     */
    public function bulkDestroy(Request $request)
    {
        $validated = $request->validate([
            'ids' => 'required|array|min:1',
            'ids.*' => 'required|integer|distinct',
        ]);

        $ids = $validated['ids'];

        $kategoris = Kategori::whereIn('id', $ids)
            ->lockForUpdate()
            ->get();

        if ($kategoris->count() !== count($ids)) {
            return redirect()
                ->route('kategori.index')
                ->with('error', 'Sebagian kategori tidak ditemukan atau sudah berada di Sampah.');
        }

        $kategoriTerpakai = [];

        foreach ($kategoris as $kategori) {
            $digunakan = Barang::withTrashed()
                ->where('kategori_id', $kategori->id)
                ->exists();

            if ($digunakan) {
                $kategoriTerpakai[] = $kategori->nama_kategori;
            }
        }

        if (!empty($kategoriTerpakai)) {
            return redirect()
                ->route('kategori.index')
                ->with(
                    'error',
                    'Tidak dapat memindahkan kategori berikut karena masih digunakan oleh data barang: ' .
                    implode(', ', $kategoriTerpakai) . '.'
                );
        }

        DB::transaction(function () use ($kategoris) {
            foreach ($kategoris as $kategori) {
                $kategori->delete();
            }
        });

        return redirect()
            ->route('kategori.index')
            ->with('success', count($ids) . ' kategori berhasil dipindahkan ke Sampah.');
    }
}
