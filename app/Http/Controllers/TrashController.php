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
use Illuminate\Validation\ValidationException;

class TrashController extends Controller
{
    /**
     * Menampilkan data yang berada di Sampah.
     */
    public function index(Request $request)
    {
        $definitions = [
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
