@extends('layouts.app')

@section('title', 'Barang Rusak')

@section('content')

<div class="container-fluid">

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <i class="bi bi-check-circle me-2"></i>
            {{ session('success') }}
            <button class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            <i class="bi bi-exclamation-circle me-2"></i>
            {{ session('error') }}
            <button class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show">
            {{ $errors->first() }}
            <button class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold">Data Barang Rusak</h3>
            <p class="text-muted mb-0">
                Kelola pencatatan barang yang mengalami kerusakan.
            </p>
        </div>

        <div class="d-flex gap-2">
            @if(auth()->user()->role === 'admin')
                <button type="button" class="btn btn-outline-primary" id="btnModePilih">
                    <i class="bi bi-check2-square me-1"></i>
                    Pilih Barang Rusak
                </button>
            @endif

            <a href="{{ route('barang-rusak.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-circle me-2"></i>
                Tambah Barang Rusak
            </a>
        </div>
    </div>

    {{-- Card --}}
    <div class="card border-0 shadow-sm">

        {{-- Pencarian dan Filter --}}
        <div class="card-body border-bottom">
            <form action="{{ route('barang-rusak.index') }}" method="GET">
                <div class="row g-2 align-items-end">

                    <div class="col-md-4">
                        <input
                            type="text"
                            name="search"
                            class="form-control"
                            placeholder="Cari nama barang..."
                            value="{{ request('search') }}">
                    </div>

                    <div class="col-md-3">
                        <input
                            type="date"
                            name="tanggal_mulai"
                            class="form-control"
                            value="{{ request('tanggal_mulai') }}">
                    </div>

                    <div class="col-md-3">
                        <input
                            type="date"
                            name="tanggal_akhir"
                            class="form-control"
                            value="{{ request('tanggal_akhir') }}">
                    </div>

                    <div class="col-md-2 d-flex gap-2">
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="bi bi-search"></i>
                            Cari
                        </button>

                        <a href="{{ route('barang-rusak.index') }}"
                           class="btn btn-secondary"
                           title="Reset filter">
                            <i class="bi bi-arrow-counterclockwise"></i>
                        </a>
                    </div>

                </div>
            </form>
        </div>

        {{-- Form Hapus Massal --}}
        @if(auth()->user()->role === 'admin')
            <form
                action="{{ route('barang-rusak.bulk-destroy') }}"
                method="POST"
                id="formHapusMassal">
                @csrf
                @method('DELETE')
            </form>

            {{-- Toolbar Pilihan --}}
            <div class="card-body border-bottom d-none" id="toolbarPilih">
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">

                    <div class="d-flex align-items-center gap-3">
                        <div class="form-check mb-0">
                            <input class="form-check-input" type="checkbox" id="pilihSemua">
                            <label class="form-check-label" for="pilihSemua">
                                Pilih Semua
                            </label>
                        </div>

                        <span class="text-muted small" id="jumlahDipilih">
                            0 data dipilih
                        </span>
                    </div>

                    <div class="d-flex gap-2">
                        <button
                            type="submit"
                            form="formHapusMassal"
                            class="btn btn-danger btn-sm"
                            id="btnHapusMassal"
                            disabled>
                            <i class="bi bi-trash me-1"></i>
                            Pindahkan ke Sampah
                        </button>

                        <button type="button" class="btn btn-secondary btn-sm" id="btnBatalPilih">
                            Batal
                        </button>
                    </div>

                </div>
            </div>
        @endif

        {{-- Tabel --}}
        <div class="card-body p-0">
            <div class="table-responsive">

                <table class="table table-hover align-middle mb-0">

                    <thead class="table-light">
                        <tr>
                            @if(auth()->user()->role === 'admin')
                                <th width="45" class="kolom-checkbox d-none"></th>
                            @endif
                            <th width="60">No</th>
                            <th>Barang</th>
                            <th>Jumlah Rusak</th>
                            <th>Tanggal</th>
                            <th>Keterangan</th>
                            <th width="170" class="kolom-aksi">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($barangRusaks as $rusak)
                            <tr>
                                @if(auth()->user()->role === 'admin')
                                    <td class="kolom-checkbox d-none">
                                        <input
                                            type="checkbox"
                                            class="form-check-input checkbox-data"
                                            name="ids[]"
                                            value="{{ $rusak->id }}"
                                            form="formHapusMassal">
                                    </td>
                                @endif

                                <td>
                                    {{ $barangRusaks->firstItem() + $loop->index }}
                                </td>

                                <td>{{ $rusak->barang->nama_barang ?? '-' }}</td>

                                <td>{{ $rusak->jumlah }}</td>

                                <td>
                                    {{ \Carbon\Carbon::parse($rusak->tanggal)->format('d-m-Y') }}
                                </td>

                                <td>{{ $rusak->keterangan ?? '-' }}</td>

                                <td class="kolom-aksi">
                                    <a href="{{ route('barang-rusak.edit', $rusak->id) }}"
                                       class="btn btn-warning btn-sm">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>

                                    <form
                                        action="{{ route('barang-rusak.destroy', $rusak->id) }}"
                                        method="POST"
                                        class="d-inline">

                                        @csrf
                                        @method('DELETE')

                                        <button
                                            class="btn btn-danger btn-sm"
                                            onclick="return confirm('Pindahkan data barang rusak ini ke Sampah?')">
                                            <i class="bi bi-trash"></i>
                                        </button>

                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="{{ auth()->user()->role === 'admin' ? 7 : 6 }}"
                                    class="text-center py-5">
                                    Data barang rusak tidak ditemukan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>

            </div>
        </div>

        {{-- Informasi dan Pagination --}}
        @if($barangRusaks->total() > 0)
            <div class="card-body border-top">
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">

                    <small class="text-muted">
                        Menampilkan
                        {{ $barangRusaks->firstItem() }}
                        sampai
                        {{ $barangRusaks->lastItem() }}
                        dari
                        {{ $barangRusaks->total() }}
                        data barang rusak
                    </small>

                    @if($barangRusaks->lastPage() > 1)
                        <nav aria-label="Navigasi halaman">
                            <ul class="pagination mb-0">
                                @foreach($barangRusaks->getUrlRange(1, $barangRusaks->lastPage()) as $page => $url)
                                    <li class="page-item {{ $barangRusaks->currentPage() == $page ? 'active' : '' }}">
                                        <a class="page-link" href="{{ $url }}">
                                            {{ $page }}
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        </nav>
                    @endif

                </div>
            </div>
        @endif

    </div>
</div>

@if(auth()->user()->role === 'admin')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const btnModePilih = document.getElementById('btnModePilih');
    const btnBatalPilih = document.getElementById('btnBatalPilih');
    const toolbarPilih = document.getElementById('toolbarPilih');
    const pilihSemua = document.getElementById('pilihSemua');
    const btnHapusMassal = document.getElementById('btnHapusMassal');
    const jumlahDipilih = document.getElementById('jumlahDipilih');
    const formHapusMassal = document.getElementById('formHapusMassal');

    const checkboxData = document.querySelectorAll('.checkbox-data');
    const kolomCheckbox = document.querySelectorAll('.kolom-checkbox');
    const kolomAksi = document.querySelectorAll('.kolom-aksi');

    function perbaruiPilihan() {
        const jumlah = document.querySelectorAll('.checkbox-data:checked').length;

        jumlahDipilih.textContent = jumlah + ' data dipilih';
        btnHapusMassal.disabled = jumlah === 0;

        pilihSemua.checked = checkboxData.length > 0 && jumlah === checkboxData.length;
        pilihSemua.indeterminate = jumlah > 0 && jumlah < checkboxData.length;
    }

    btnModePilih.addEventListener('click', function () {
        toolbarPilih.classList.remove('d-none');
        kolomCheckbox.forEach(el => el.classList.remove('d-none'));
        kolomAksi.forEach(el => el.classList.add('d-none'));
        btnModePilih.classList.add('d-none');
    });

    btnBatalPilih.addEventListener('click', function () {
        toolbarPilih.classList.add('d-none');
        kolomCheckbox.forEach(el => el.classList.add('d-none'));
        kolomAksi.forEach(el => el.classList.remove('d-none'));

        checkboxData.forEach(cb => cb.checked = false);
        pilihSemua.checked = false;

        btnModePilih.classList.remove('d-none');
        perbaruiPilihan();
    });

    pilihSemua.addEventListener('change', function () {
        checkboxData.forEach(cb => cb.checked = pilihSemua.checked);
        perbaruiPilihan();
    });

    checkboxData.forEach(cb => {
        cb.addEventListener('change', perbaruiPilihan);
    });

    formHapusMassal.addEventListener('submit', function (e) {
        const jumlah = document.querySelectorAll('.checkbox-data:checked').length;

        if (jumlah === 0) {
            e.preventDefault();
            return;
        }

        if (!confirm('Pindahkan ' + jumlah + ' data barang rusak ke Sampah? Stok barang akan dikembalikan.')) {
            e.preventDefault();
        }
    });
});
</script>
@endif

@endsection
