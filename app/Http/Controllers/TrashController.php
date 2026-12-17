<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\BarangMasuk;
use App\Models\BarangKeluar;
use App\Models\BarangRusak;
use App\Models\Kategori;
use App\Models\Supplier;
use App\Models\Modal;
use App\Models\Pemasukan;
use App\Models\Pengeluaran;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class TrashController extends Controller
{
    /**
     * Daftar jenis data Sampah.
     */
    private function definitions()
    {
        return [
            'barang' => ['model' => Barang::class, 'label' => 'Barang'],
            'kategori' => ['model' => Kategori::class, 'label' => 'Kategori'],
            'supplier' => ['model' => Supplier::class, 'label' => 'Supplier'],
            'barang_masuk' => ['model' => BarangMasuk::class, 'label' => 'Barang Masuk'],
            'barang_keluar' => ['model' => BarangKeluar::class, 'label' => 'Barang Keluar'],
            'barang_rusak' => ['model' => BarangRusak::class, 'label' => 'Barang Rusak'],
            'modal' => ['model' => Modal::class, 'label' => 'Modal'],
            'pemasukan' => ['model' => Pemasukan::class, 'label' => 'Pemasukan'],
            'pengeluaran' => ['model' => Pengeluaran::class, 'label' => 'Pengeluaran'],
            'user' => ['model' => User::class, 'label' => 'Pengguna'],
        ];
    }

    /**
     * Menampilkan data yang berada di Sampah.
     */
    public function index(Request $request)
    {
        $definitions = $this->definitions();

        $filter = $request->input('jenis', 'semua');

        if ($filter !== 'semua' && !array_key_exists($filter, $definitions)) {
            $filter = 'semua';
        }

        $sampahs = collect();

        foreach ($definitions as $type => $definition) {
            if ($filter !== 'semua' && $filter !== $type) {
                continue;
            }

            $records = $definition['model']::onlyTrashed()->get();

            foreach ($records as $record) {
                $nama = match ($type) {
                    'barang' => $record->nama_barang,
                    'kategori' => $record->nama_kategori,
                    'supplier' => $record->nama_supplier,
                    'barang_masuk',
                    'barang_keluar',
                    'barang_rusak' => optional($record->barang)->nama_barang ?? 'Barang tidak tersedia',
                    'modal' => 'Modal',
                    'pemasukan' => $record->nama_pemasukan,
                    'pengeluaran' => $record->nama_pengeluaran,
                    'user' => $record->name,
                    default => '-',
                };

                $keterangan = match ($type) {
                    'barang' => 'Kode: ' . $record->kode_barang,
                    'kategori' => $record->deskripsi ?? '-',
                    'supplier' => $record->no_hp ?? '-',
                    'barang_masuk',
                    'barang_keluar',
                    'barang_rusak' => 'Jumlah: ' . $record->jumlah,
                    'modal',
                    'pemasukan',
                    'pengeluaran' => 'Nominal: Rp ' . number_format((float) $record->nominal, 0, ',', '.'),
                    'user' => $record->email,
                    default => '-',
                };

                $sampahs->push([
                    'id' => $record->id,
                    'type' => $type,
                    'jenis' => $definition['label'],
                    'nama' => $nama,
                    'keterangan' => $keterangan,
                    'deleted_at' => $record->deleted_at,
                ]);
            }
        }

        $sampahs = $sampahs->sortByDesc('deleted_at')->values();

        return view('sampah.index', compact('sampahs', 'filter'));
    }

    /**
     * Menghapus beberapa data Sampah secara permanen.
     */
    public function bulkDestroy(Request $request)
    {
        $allowedTypes = array_keys($this->definitions());

        $validated = $request->validate([
            'items' => 'required|array|min:1',
            'items.*.type' => 'required|string|in:' . implode(',', $allowedTypes),
            'items.*.id' => 'required|integer|min:1',
        ], [
            'items.required' => 'Pilih minimal satu data untuk dihapus.',
            'items.min' => 'Pilih minimal satu data untuk dihapus.',
        ]);

        $groupedIds = collect($validated['items'])
            ->groupBy('type')
            ->map(fn ($items) => $items->pluck('id')->unique()->values()->all())
            ->all();

        $gambarYangDihapus = [];
        $jumlahDihapus = 0;

        DB::transaction(function () use (
            $groupedIds,
            &$gambarYangDihapus,
            &$jumlahDihapus
        ) {
            $definitions = $this->definitions();
            $records = [];

            // Ambil semua data yang dipilih.
            foreach ($groupedIds as $type => $ids) {
                $model = $definitions[$type]['model'];

                $data = $model::onlyTrashed()
                    ->whereIn('id', $ids)
                    ->lockForUpdate()
                    ->get();

                if ($data->count() !== count($ids)) {
                    throw ValidationException::withMessages([
                        'items' => 'Ada data yang tidak ditemukan di Sampah. Muat ulang halaman.',
                    ]);
                }

                $records[$type] = $data;
            }

            // Lindungi akun Admin.
            foreach ($records['user'] ?? [] as $user) {
                if ($user->role === 'admin') {
                    throw ValidationException::withMessages([
                        'items' => 'Akun Admin tidak boleh dihapus permanen melalui Sampah.',
                    ]);
                }
            }

            // Pemasukan otomatis harus dipilih bersama Barang Keluar.
            foreach ($records['pemasukan'] ?? [] as $pemasukan) {
                if (
                    $pemasukan->barang_keluar_id !== null &&
                    !in_array(
                        $pemasukan->barang_keluar_id,
                        $groupedIds['barang_keluar'] ?? [],
                        true
                    )
                ) {
                    throw ValidationException::withMessages([
                        'items' => 'Pemasukan otomatis harus dihapus bersama transaksi Barang Keluar terkait.',
                    ]);
                }
            }

            // Pengeluaran otomatis harus dipilih bersama Barang Masuk.
            foreach ($records['pengeluaran'] ?? [] as $pengeluaran) {
                if (
                    $pengeluaran->barang_masuk_id !== null &&
                    !in_array(
                        $pengeluaran->barang_masuk_id,
                        $groupedIds['barang_masuk'] ?? [],
                        true
                    )
                ) {
                    throw ValidationException::withMessages([
                        'items' => 'Pengeluaran otomatis harus dihapus bersama transaksi Barang Masuk terkait.',
                    ]);
                }
            }

            $barangIds = $groupedIds['barang'] ?? [];
            $barangMasukIds = $groupedIds['barang_masuk'] ?? [];
            $barangKeluarIds = $groupedIds['barang_keluar'] ?? [];
            $barangRusakIds = $groupedIds['barang_rusak'] ?? [];

            // Barang hanya boleh dihapus jika seluruh riwayat transaksinya
            // sudah ikut dipilih untuk dihapus.
            foreach ($records['barang'] ?? [] as $barang) {
                $transaksiMasukAda = BarangMasuk::withTrashed()
                    ->where('barang_id', $barang->id)
                    ->when(count($barangMasukIds) > 0, function ($query) use ($barangMasukIds) {
                        $query->whereNotIn('id', $barangMasukIds);
                    })
                    ->exists();

                $transaksiKeluarAda = BarangKeluar::withTrashed()
                    ->where('barang_id', $barang->id)
                    ->when(count($barangKeluarIds) > 0, function ($query) use ($barangKeluarIds) {
                        $query->whereNotIn('id', $barangKeluarIds);
                    })
                    ->exists();

                $transaksiRusakAda = BarangRusak::withTrashed()
                    ->where('barang_id', $barang->id)
                    ->when(count($barangRusakIds) > 0, function ($query) use ($barangRusakIds) {
                        $query->whereNotIn('id', $barangRusakIds);
                    })
                    ->exists();

                if ($transaksiMasukAda || $transaksiKeluarAda || $transaksiRusakAda) {
                    throw ValidationException::withMessages([
                        'items' => 'Barang "' . $barang->nama_barang . '" masih memiliki riwayat transaksi. Pilih juga seluruh transaksi terkait sebelum menghapus Barang.',
                    ]);
                }
            }

            // Kategori tidak boleh dihapus jika masih digunakan Barang lain.
            foreach ($records['kategori'] ?? [] as $kategori) {
                $masihDigunakan = Barang::withTrashed()
                    ->where('kategori_id', $kategori->id)
                    ->when(count($barangIds) > 0, function ($query) use ($barangIds) {
                        $query->whereNotIn('id', $barangIds);
                    })
                    ->exists();

                if ($masihDigunakan) {
                    throw ValidationException::withMessages([
                        'items' => 'Kategori "' . $kategori->nama_kategori . '" masih digunakan oleh data Barang.',
                    ]);
                }
            }

            // Supplier tidak boleh dihapus jika masih digunakan Barang lain.
            foreach ($records['supplier'] ?? [] as $supplier) {
                $masihDigunakan = Barang::withTrashed()
                    ->where('supplier_id', $supplier->id)
                    ->when(count($barangIds) > 0, function ($query) use ($barangIds) {
                        $query->whereNotIn('id', $barangIds);
                    })
                    ->exists();

                if ($masihDigunakan) {
                    throw ValidationException::withMessages([
                        'items' => 'Supplier "' . $supplier->nama_supplier . '" masih digunakan oleh data Barang.',
                    ]);
                }
            }

            // Simpan lokasi gambar sebelum Barang dihapus.
            foreach ($records['barang'] ?? [] as $barang) {
                if ($barang->gambar) {
                    $gambarYangDihapus[] = $barang->gambar;
                }
            }

            // Hapus transaksi terlebih dahulu.
            // Pemasukan/Pengeluaran otomatis mengikuti cascade database.
            foreach (['barang_masuk', 'barang_keluar', 'barang_rusak'] as $type) {
                foreach ($records[$type] ?? [] as $record) {
                    $record->forceDelete();
                    $jumlahDihapus++;
                }
            }

            // Hapus data keuangan dan data lainnya.
            foreach (['pemasukan', 'pengeluaran', 'modal', 'user'] as $type) {
                foreach ($records[$type] ?? [] as $record) {
                    // Data otomatis sudah terhapus melalui transaksi induknya.
                    if (
                        $type === 'pemasukan' &&
                        $record->barang_keluar_id !== null
                    ) {
                        continue;
                    }

                    if (
                        $type === 'pengeluaran' &&
                        $record->barang_masuk_id !== null
                    ) {
                        continue;
                    }

                    $record->forceDelete();
                    $jumlahDihapus++;
                }
            }

            // Hapus Barang setelah seluruh transaksi terkait dihapus.
            foreach ($records['barang'] ?? [] as $barang) {
                $barang->forceDelete();
                $jumlahDihapus++;
            }

            // Hapus Kategori dan Supplier setelah Barang terkait tidak ada.
            foreach (['kategori', 'supplier'] as $type) {
                foreach ($records[$type] ?? [] as $record) {
                    $record->forceDelete();
                    $jumlahDihapus++;
                }
            }
        });

        // Hapus file gambar hanya setelah transaksi database berhasil.
        if (!empty($gambarYangDihapus)) {
            Storage::disk('public')->delete($gambarYangDihapus);
        }

        return redirect()
            ->route('sampah.index')
            ->with('success', $jumlahDihapus . ' data berhasil dihapus permanen.');
    }

    /**
     * Memulihkan data dari Sampah.
     */
    public function restore($type, $id)
    {
        $allowedTypes = [
            'barang',
            'kategori',
            'supplier',
            'barang_masuk',
            'barang_keluar',
            'barang_rusak',
            'modal',
            'pemasukan',
            'pengeluaran',
            'user',
        ];

        if (!in_array($type, $allowedTypes, true)) {
            abort(404);
        }

        DB::transaction(function () use ($type, $id) {
            switch ($type) {
                case 'barang':
                    Barang::onlyTrashed()->findOrFail($id)->restore();
                    break;

                case 'kategori':
                    Kategori::onlyTrashed()->findOrFail($id)->restore();
                    break;

                case 'supplier':
                    Supplier::onlyTrashed()->findOrFail($id)->restore();
                    break;

                case 'barang_masuk':
                    $record = BarangMasuk::onlyTrashed()
                        ->lockForUpdate()
                        ->findOrFail($id);

                    $barang = Barang::withTrashed()
                        ->lockForUpdate()
                        ->findOrFail($record->barang_id);

                    $record->restore();
                    $barang->increment('stok', $record->jumlah);

                    $pengeluaran = $record->pengeluaran()->first();

                    if ($pengeluaran && $pengeluaran->trashed()) {
                        $pengeluaran->restore();
                    }
                    break;

                case 'barang_keluar':
                    $record = BarangKeluar::onlyTrashed()
                        ->lockForUpdate()
                        ->findOrFail($id);

                    $barang = Barang::withTrashed()
                        ->lockForUpdate()
                        ->findOrFail($record->barang_id);

                    if ($barang->stok < $record->jumlah) {
                        throw ValidationException::withMessages([
                            'stok' => 'Stok barang tidak mencukupi untuk memulihkan transaksi Barang Keluar.',
                        ]);
                    }

                    $record->restore();
                    $barang->decrement('stok', $record->jumlah);

                    $pemasukan = $record->pemasukan()->first();

                    if ($pemasukan && $pemasukan->trashed()) {
                        $pemasukan->restore();
                    }
                    break;

                case 'barang_rusak':
                    $record = BarangRusak::onlyTrashed()
                        ->lockForUpdate()
                        ->findOrFail($id);

                    $barang = Barang::withTrashed()
                        ->lockForUpdate()
                        ->findOrFail($record->barang_id);

                    if ($barang->stok < $record->jumlah) {
                        throw ValidationException::withMessages([
                            'stok' => 'Stok barang tidak mencukupi untuk memulihkan catatan Barang Rusak.',
                        ]);
                    }

                    $record->restore();
                    $barang->decrement('stok', $record->jumlah);
                    break;

                case 'modal':
                    Modal::onlyTrashed()->findOrFail($id)->restore();
                    break;

                case 'pemasukan':
                    $record = Pemasukan::onlyTrashed()->findOrFail($id);

                    if ($record->barang_keluar_id !== null) {
                        throw ValidationException::withMessages([
                            'pemasukan' => 'Pemasukan otomatis harus dipulihkan melalui transaksi Barang Keluar.',
                        ]);
                    }

                    $record->restore();
                    break;

                case 'pengeluaran':
                    $record = Pengeluaran::onlyTrashed()->findOrFail($id);

                    if ($record->barang_masuk_id !== null) {
                        throw ValidationException::withMessages([
                            'pengeluaran' => 'Pengeluaran otomatis harus dipulihkan melalui transaksi Barang Masuk.',
                        ]);
                    }

                    $record->restore();
                    break;

                case 'user':
                    $record = User::onlyTrashed()
                        ->lockForUpdate()
                        ->findOrFail($id);

                    if (
                        $record->role === 'user' &&
                        User::where('role', 'user')->count() >= 3
                    ) {
                        throw ValidationException::withMessages([
                            'user' => 'Jumlah akun User sudah mencapai batas maksimal 3 akun.',
                        ]);
                    }

                    $record->restore();
                    break;
            }
        });

        return redirect()
            ->route('sampah.index')
            ->with('success', 'Data berhasil dipulihkan.');
    }
}
