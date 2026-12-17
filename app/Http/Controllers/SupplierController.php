<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SupplierController extends Controller
{
    /**
     * Menampilkan daftar supplier.
     */
    public function index(Request $request)
    {
        $query = Supplier::query();

        if ($request->filled('search')) {
            $query->where('nama_supplier', 'like', '%' . $request->search . '%');
        }

        $suppliers = $query
            ->orderBy('id', 'asc')
            ->paginate(10)
            ->withQueryString();

        return view('master.supplier.index', compact('suppliers'));
    }

    /**
     * Menampilkan form tambah supplier.
     */
    public function create()
    {
        return view('master.supplier.create');
    }

    /**
     * Menyimpan data supplier.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_supplier' => 'required|max:100',
            'no_hp'         => 'nullable|max:20',
            'alamat'        => 'nullable',
        ]);

        Supplier::create([
            'nama_supplier' => $request->nama_supplier,
            'no_hp'         => $request->no_hp,
            'alamat'        => $request->alamat,
        ]);

        return redirect()
            ->route('supplier.index')
            ->with('success', 'Supplier berhasil ditambahkan.');
    }

    /**
     * Menampilkan detail supplier.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Menampilkan form edit supplier.
     */
    public function edit(Supplier $supplier)
    {
        return view('master.supplier.edit', compact('supplier'));
    }

    /**
     * Memperbarui data supplier.
     */
    public function update(Request $request, Supplier $supplier)
    {
        $request->validate([
            'nama_supplier' => 'required|max:100',
            'no_hp'         => 'nullable|max:20',
            'alamat'        => 'nullable',
        ]);

        $supplier->update([
            'nama_supplier' => $request->nama_supplier,
            'no_hp'         => $request->no_hp,
            'alamat'        => $request->alamat,
        ]);

        return redirect()
            ->route('supplier.index')
            ->with('success', 'Supplier berhasil diperbarui.');
    }

    /**
     * Memindahkan satu supplier ke Sampah.
     */
    public function destroy(Supplier $supplier)
    {
        $barangTerkait = Barang::withTrashed()
            ->where('supplier_id', $supplier->id)
            ->exists();

        if ($barangTerkait) {
            return redirect()
                ->route('supplier.index')
                ->with('error', 'Supplier tidak dapat dihapus karena masih digunakan oleh data barang.');
        }

        $supplier->delete();

        return redirect()
            ->route('supplier.index')
            ->with('success', 'Supplier berhasil dipindahkan ke Sampah.');
    }

    /**
     * Memindahkan beberapa supplier ke Sampah.
     */
    public function bulkDestroy(Request $request)
    {
        $validated = $request->validate([
            'ids' => 'required|array|min:1',
            'ids.*' => 'required|integer|distinct',
        ]);

        $ids = $validated['ids'];

        $suppliers = Supplier::whereIn('id', $ids)
            ->lockForUpdate()
            ->get();

        if ($suppliers->count() !== count($ids)) {
            return redirect()
                ->route('supplier.index')
                ->with('error', 'Sebagian supplier tidak ditemukan atau sudah berada di Sampah.');
        }

        $supplierTerpakai = [];

        foreach ($suppliers as $supplier) {
            $digunakan = Barang::withTrashed()
                ->where('supplier_id', $supplier->id)
                ->exists();

            if ($digunakan) {
                $supplierTerpakai[] = $supplier->nama_supplier;
            }
        }

        if (!empty($supplierTerpakai)) {
            return redirect()
                ->route('supplier.index')
                ->with(
                    'error',
                    'Tidak dapat memindahkan supplier berikut karena masih digunakan oleh data barang: ' .
                    implode(', ', $supplierTerpakai) . '.'
                );
        }

        DB::transaction(function () use ($suppliers) {
            foreach ($suppliers as $supplier) {
                $supplier->delete();
            }
        });

        return redirect()
            ->route('supplier.index')
            ->with('success', count($ids) . ' supplier berhasil dipindahkan ke Sampah.');
    }
}
