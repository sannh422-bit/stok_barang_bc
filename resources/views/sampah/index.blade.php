@extends('layouts.app')

@section('title', 'Sampah')

@section('content')
<div class="container-fluid">

    {{-- NOTIFIKASI --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <i class="bi bi-check-circle me-2"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show">
            <i class="bi bi-exclamation-circle me-2"></i>
            {{ $errors->first() }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- HEADER --}}
    <div class="mb-4">
        <h3 class="fw-bold mb-1">Sampah</h3>
        <p class="text-muted mb-0">
            Kelola, pulihkan, atau hapus permanen data yang telah dihapus.
        </p>
    </div>

    <div class="card border-0 shadow-sm">

        {{-- FILTER --}}
        <div class="card-body border-bottom">
            <form action="{{ route('sampah.index') }}" method="GET">
                <div class="row g-2">
                    <div class="col-md-4">
                        <select name="jenis" class="form-select">
                            <option value="semua" {{ $filter === 'semua' ? 'selected' : '' }}>Semua Jenis Data</option>
                            <option value="barang" {{ $filter === 'barang' ? 'selected' : '' }}>Barang</option>
                            <option value="kategori" {{ $filter === 'kategori' ? 'selected' : '' }}>Kategori</option>
                            <option value="supplier" {{ $filter === 'supplier' ? 'selected' : '' }}>Supplier</option>
                            <option value="barang_masuk" {{ $filter === 'barang_masuk' ? 'selected' : '' }}>Barang Masuk</option>
                            <option value="barang_keluar" {{ $filter === 'barang_keluar' ? 'selected' : '' }}>Barang Keluar</option>
                            <option value="barang_rusak" {{ $filter === 'barang_rusak' ? 'selected' : '' }}>Barang Rusak</option>
                            <option value="modal" {{ $filter === 'modal' ? 'selected' : '' }}>Modal</option>
                            <option value="pemasukan" {{ $filter === 'pemasukan' ? 'selected' : '' }}>Pemasukan</option>
                            <option value="pengeluaran" {{ $filter === 'pengeluaran' ? 'selected' : '' }}>Pengeluaran</option>
                            <option value="user" {{ $filter === 'user' ? 'selected' : '' }}>Pengguna</option>
                        </select>
                    </div>

                    <div class="col-md-3 d-flex gap-2">
                        <button type="submit" class="btn btn-primary flex-fill">
                            <i class="bi bi-filter me-1"></i> Filter
                        </button>

                        <a href="{{ route('sampah.index') }}"
                           class="btn btn-secondary"
                           title="Reset Filter">
                            <i class="bi bi-arrow-counterclockwise"></i>
                        </a>
                    </div>
                </div>
            </form>
        </div>

        {{-- FORM HAPUS MASSAL TERPISAH --}}
        <form id="formHapusMassal"
              action="{{ route('sampah.bulk-destroy') }}"
              method="POST">
            @csrf
            @method('DELETE')
        </form>

        {{-- TOOLBAR --}}
        <div class="card-body border-bottom">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
                <span class="text-muted">
                    <span id="jumlahTerpilih">0</span> data dipilih
                </span>

                <button type="submit"
                        form="formHapusMassal"
                        class="btn btn-danger"
                        id="tombolHapus"
                        disabled>
                    <i class="bi bi-trash3 me-1"></i>
                    Hapus Permanen
                </button>
            </div>
        </div>

        {{-- TABEL --}}
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th width="45" class="text-center">
                                <input type="checkbox"
                                       class="form-check-input"
                                       id="pilihSemua"
                                       title="Pilih Semua">
                            </th>
                            <th>No</th>
                            <th>Jenis Data</th>
                            <th>Nama Data</th>
                            <th>Keterangan</th>
                            <th>Tanggal Dihapus</th>
                            <th width="120">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($sampahs as $sampah)
                            <tr>
                                <td class="text-center">
                                    <input type="checkbox"
                                           class="form-check-input pilih-data"
                                           form="formHapusMassal"
                                           name="items[{{ $loop->index }}][id]"
                                           value="{{ $sampah['id'] }}"
                                           data-type="{{ $sampah['type'] }}">

                                    <input type="hidden"
                                           class="jenis-data"
                                           form="formHapusMassal"
                                           name="items[{{ $loop->index }}][type]"
                                           value="{{ $sampah['type'] }}"
                                           disabled>
                                </td>

                                <td>{{ $loop->iteration }}</td>

                                <td>
                                    <span class="badge bg-secondary">
                                        {{ $sampah['jenis'] }}
                                    </span>
                                </td>

                                <td class="fw-semibold">
                                    {{ $sampah['nama'] ?? '-' }}
                                </td>

                                <td>{{ $sampah['keterangan'] ?? '-' }}</td>

                                <td>
                                    {{ $sampah['deleted_at']
                                        ? \Carbon\Carbon::parse($sampah['deleted_at'])->format('d-m-Y H:i')
                                        : '-' }}
                                </td>

                                <td>
                                    <form action="{{ route('sampah.restore', [
                                            'type' => $sampah['type'],
                                            'id' => $sampah['id']
                                        ]) }}"
                                        method="POST"
                                        class="d-inline">
                                        @csrf

                                        <button type="submit"
                                                class="btn btn-success btn-sm"
                                                onclick="return confirm('Pulihkan data ini?')"
                                                title="Pulihkan Data">
                                            <i class="bi bi-arrow-counterclockwise"></i>
                                            Pulihkan
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-5">
                                    <i class="bi bi-trash3 text-muted fs-1 d-block mb-2"></i>
                                    <span class="text-muted">
                                        Tidak ada data di Sampah.
                                    </span>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- FOOTER --}}
        <div class="card-body border-top">
            <small class="text-muted">
                Menampilkan {{ $sampahs->count() }} data di Sampah.
            </small>
        </div>

    </div>
</div>

{{-- SCRIPT PILIH DATA --}}
<script>
document.addEventListener('DOMContentLoaded', function () {
    const pilihSemua = document.getElementById('pilihSemua');
    const checkboxData = document.querySelectorAll('.pilih-data');
    const jumlahTerpilih = document.getElementById('jumlahTerpilih');
    const tombolHapus = document.getElementById('tombolHapus');
    const formHapus = document.getElementById('formHapusMassal');

    function perbaruiPilihan() {
        let jumlah = 0;

        checkboxData.forEach(function (checkbox) {
            const inputJenis = checkbox.parentElement.querySelector('.jenis-data');

            if (checkbox.checked) {
                jumlah++;
                inputJenis.disabled = false;
            } else {
                inputJenis.disabled = true;
            }
        });

        jumlahTerpilih.textContent = jumlah;
        tombolHapus.disabled = jumlah === 0;

        pilihSemua.checked =
            checkboxData.length > 0 &&
            jumlah === checkboxData.length;

        pilihSemua.indeterminate =
            jumlah > 0 &&
            jumlah < checkboxData.length;
    }

    pilihSemua.addEventListener('change', function () {
        checkboxData.forEach(function (checkbox) {
            checkbox.checked = pilihSemua.checked;
        });

        perbaruiPilihan();
    });

    checkboxData.forEach(function (checkbox) {
        checkbox.addEventListener('change', perbaruiPilihan);
    });

    formHapus.addEventListener('submit', function (event) {
        const jumlah = document.querySelectorAll('.pilih-data:checked').length;

        if (jumlah === 0) {
            event.preventDefault();
            alert('Pilih minimal satu data terlebih dahulu.');
            return;
        }

        if (!confirm(
            'Yakin ingin menghapus permanen ' + jumlah +
            ' data terpilih? Data tidak dapat dipulihkan lagi.'
        )) {
            event.preventDefault();
        }
    });

    perbaruiPilihan();
});
</script>

@endsection
