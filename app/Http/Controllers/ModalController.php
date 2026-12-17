<?php

namespace App\Http\Controllers;

use App\Models\Modal;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ModalController extends Controller
{
    /**
     * Menampilkan daftar modal.
     */
    public function index(Request $request)
    {
        $query = Modal::query();

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where('keterangan', 'like', '%' . $search . '%');
        }

        if ($request->filled('tanggal_mulai')) {
            $query->whereDate('tanggal', '>=', $request->tanggal_mulai);
        }

        if ($request->filled('tanggal_akhir')) {
            $query->whereDate('tanggal', '<=', $request->tanggal_akhir);
        }

        $totalModal = (clone $query)->sum('nominal');

        $modals = $query
            ->latest('tanggal')
            ->paginate(10)
            ->withQueryString();

        return view('keuangan.modal.index', compact(
            'modals',
            'totalModal'
        ));
    }

    /**
     * Menampilkan form tambah modal.
     */
    public function create()
    {
        return view('keuangan.modal.create');
    }

    /**
     * Menyimpan modal.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nominal' => 'required|numeric|min:1',
            'tanggal' => 'required|date',
            'keterangan' => 'nullable|string|max:255',
        ]);

        Modal::create($validated);

        return redirect()
            ->route('modal.index')
            ->with('success', 'Data modal berhasil ditambahkan.');
    }

    /**
     * Menampilkan detail modal.
     */
    public function show(Modal $modal)
    {
        return redirect()->route('modal.index');
    }

    /**
     * Menampilkan form edit modal.
     */
    public function edit(Modal $modal)
    {
        return view('keuangan.modal.edit', compact('modal'));
    }

    /**
     * Memperbarui modal.
     */
    public function update(Request $request, Modal $modal)
    {
        $validated = $request->validate([
            'nominal' => 'required|numeric|min:1',
            'tanggal' => 'required|date',
            'keterangan' => 'nullable|string|max:255',
        ]);

        $modal->update($validated);

        return redirect()
            ->route('modal.index')
            ->with('success', 'Data modal berhasil diperbarui.');
    }

    /**
     * Memindahkan modal ke Sampah.
     */
    public function destroy(Modal $modal)
    {
        $modal->delete();

        return redirect()
            ->route('modal.index')
            ->with('success', 'Data modal berhasil dipindahkan ke Sampah.');
    }

    /**
     * Memindahkan beberapa data modal ke Sampah.
     */
    public function bulkDestroy(Request $request)
    {
        $validated = $request->validate([
            'ids' => 'required|array|min:1',
            'ids.*' => 'required|integer|distinct',
        ]);

        $jumlah = DB::transaction(function () use ($validated) {
            $modals = Modal::whereIn('id', $validated['ids'])
                ->lockForUpdate()
                ->get();

            if ($modals->count() !== count($validated['ids'])) {
                throw ValidationException::withMessages([
                    'ids' => 'Ada data modal yang tidak ditemukan atau sudah berada di Sampah. Silakan muat ulang halaman.',
                ]);
            }

            foreach ($modals as $modal) {
                $modal->delete();
            }

            return $modals->count();
        });

        return redirect()
            ->route('modal.index')
            ->with('success', $jumlah . ' data modal berhasil dipindahkan ke Sampah.');
    }
}
