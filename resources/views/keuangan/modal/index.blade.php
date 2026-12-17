@extends('layouts.app')

@section('title', 'Data Modal')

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
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>
            <h3 class="fw-bold mb-1">Data Modal</h3>
            <p class="text-muted mb-0">
                Kelola seluruh pencatatan modal Business Center.
            </p>
        </div>

        <a href="{{ route('modal.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle me-2"></i>
            Tambah Modal
        </a>

    </div>

    {{-- Ringkasan --}}
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="bg-primary bg-opacity-10 rounded-circle p-3 me-3 d-flex align-items-center justify-content-center"
                             style="width: 60px; height: 60px;">
                            <i class="bi bi-wallet2 text-primary fs-4"></i>
                        </div>

                        <div>
                            <p class="text-muted mb-1">Total Modal</p>
                            <h4 class="fw-bold text-primary mb-0">
                                Rp {{ number_format($totalModal, 0, ',', '.') }}
                            </h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Tabel --}}
    <div class="card border-0 shadow-sm">

        {{-- Pencarian dan Filter --}}
        <div class="card-body border-bottom">

            <form action="{{ route('modal.index') }}" method="GET">
                <div class="row g-2">

                    <div class="col-md-4">
                        <input
                            type="text"
                            name="search"
                            class="form-control"
                            placeholder="Cari keterangan modal..."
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

                    <div class="col-md-1">
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="bi bi-search"></i>
                        </button>
                    </div>

                    <div class="col-md-1">
                        <a href="{{ route('modal.index') }}" class="btn btn-secondary w-100">
                            <i class="bi bi-arrow-counterclockwise"></i>
                        </a>
                    </div>

                </div>
            </form>

        </div>

        {{-- Tombol sortir hapus --}}
        @if(auth()->user()->role === 'admin')
            <div class="card-body border-bottom">
                <div class="d-flex justify-content-end align-items-center flex-wrap gap-2">

                    <div id="aksiNormal">
                        <button type="button" class="btn btn-outline-primary" id="btnModePilih">
                            <i class="bi bi-check2-square me-1"></i>
                            Pilih Modal
                        </button>
                    </div>

                    <div id="aksiPilih" class="d-none align-items-center flex-wrap gap-2">
                        <span class="text-muted small" id="jumlahTerpilih">
                            0 modal dipilih
                        </span>

                        <button
                            type="submit"
                            form="formHapusMassal"
                            class="btn btn-danger"
                            id="btnHapusMassal"
                            disabled>
                            <i class="bi bi-trash me-1"></i>
                            Pindahkan ke Sampah
                        </button>

                        <button type="button" class="btn btn-secondary" id="btnBatalPilih">
                            Batal
                        </button>
                    </div>

                </div>
            </div>
        @endif

        {{-- Form hapus massal --}}
        <form
            action="{{ route('modal.bulk-destroy') }}"
            method="POST"
            id="formHapusMassal"
            onsubmit="return confirm('Yakin ingin memindahkan semua data modal yang dipilih ke Sampah?')">

            @csrf
            @method('DELETE')

        </form>

        {{-- Isi Tabel --}}
        <div class="card-body p-0">
            <div class="table-responsive">

                <table class="table table-hover align-middle mb-0">

                    <thead class="table-light">
                        <tr>
                            @if(auth()->user()->role === 'admin')
                                <th width="45" class="text-center kolom-checkbox d-none">
                                    <input type="checkbox" class="form-check-input" id="pilihSemua">
                                </th>
                            @endif

                            <th width="70">No</th>
                            <th>Tanggal</th>
                            <th>Nominal Modal</th>
                            <th>Keterangan</th>
                            <th width="150">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($modals as $modal)
                            <tr>

                                @if(auth()->user()->role === 'admin')
                                    <td class="text-center kolom-checkbox d-none">
                                        <input
                                            type="checkbox"
                                            class="form-check-input checkbox-modal"
                                            name="ids[]"
                                            value="{{ $modal->id }}"
                                            form="formHapusMassal">
                                    </td>
                                @endif

                                <td>
                                    {{ $modals->firstItem() + $loop->index }}
                                </td>

                                <td>
                                    {{ $modal->tanggal->format('d-m-Y') }}
                                </td>

                                <td class="fw-semibold text-primary">
                                    Rp{{ number_format($modal->nominal, 0, ',', '.') }}
                                </td>

                                <td>
                                    {{ $modal->keterangan ?? '-' }}
                                </td>

                                <td class="aksi-normal">
                                    <a
                                        href="{{ route('modal.edit', $modal->id) }}"
                                        class="btn btn-warning btn-sm">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>

                                    <form
                                        action="{{ route('modal.destroy', $modal->id) }}"
                                        method="POST"
                                        class="d-inline">

                                        @csrf
                                        @method('DELETE')

                                        <button
                                            type="submit"
                                            class="btn btn-danger btn-sm"
                                            onclick="return confirm('Yakin ingin menghapus data modal ini?')">
                                            <i class="bi bi-trash"></i>
                                        </button>

                                    </form>
                                </td>

                            </tr>

                        @empty
                            <tr>
                                <td colspan="{{ auth()->user()->role === 'admin' ? 6 : 5 }}"
                                    class="text-center py-5">
                                    Data modal belum tersedia.
                                </td>
                            </tr>
                        @endforelse

                    </tbody>

                </table>
            </div>
        </div>

        {{-- Pagination --}}
        @if($modals->total() > 0)
            <div class="card-body border-top">
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">

                    <small class="text-muted">
                        Menampilkan {{ $modals->firstItem() }}
                        sampai {{ $modals->lastItem() }}
                        dari {{ $modals->total() }} data modal
                    </small>

                    @if($modals->lastPage() > 1)
                        <nav aria-label="Navigasi halaman">
                            <ul class="pagination mb-0">

                                @foreach($modals->getUrlRange(1, $modals->lastPage()) as $page => $url)
                                    <li class="page-item {{ $modals->currentPage() == $page ? 'active' : '' }}">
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
    const aksiNormal = document.getElementById('aksiNormal');
    const aksiPilih = document.getElementById('aksiPilih');
    const pilihSemua = document.getElementById('pilihSemua');
    const checkboxModal = document.querySelectorAll('.checkbox-modal');
    const kolomCheckbox = document.querySelectorAll('.kolom-checkbox');
    const aksiBaris = document.querySelectorAll('.aksi-normal');
    const jumlahTerpilih = document.getElementById('jumlahTerpilih');
    const btnHapusMassal = document.getElementById('btnHapusMassal');

    function perbaruiJumlah() {
        const jumlah = document.querySelectorAll('.checkbox-modal:checked').length;

        jumlahTerpilih.textContent = jumlah + ' modal dipilih';
        btnHapusMassal.disabled = jumlah === 0;

        pilihSemua.checked =
            checkboxModal.length > 0 &&
            jumlah === checkboxModal.length;

        pilihSemua.indeterminate =
            jumlah > 0 && jumlah < checkboxModal.length;
    }

    btnModePilih.addEventListener('click', function () {
        aksiNormal.classList.add('d-none');
        aksiPilih.classList.remove('d-none');
        aksiPilih.classList.add('d-flex');

        kolomCheckbox.forEach(function (kolom) {
            kolom.classList.remove('d-none');
        });

        aksiBaris.forEach(function (aksi) {
            aksi.classList.add('d-none');
        });

        perbaruiJumlah();
    });

    btnBatalPilih.addEventListener('click', function () {
        checkboxModal.forEach(function (checkbox) {
            checkbox.checked = false;
        });

        pilihSemua.checked = false;
        pilihSemua.indeterminate = false;

        aksiPilih.classList.add('d-none');
        aksiPilih.classList.remove('d-flex');
        aksiNormal.classList.remove('d-none');

        kolomCheckbox.forEach(function (kolom) {
            kolom.classList.add('d-none');
        });

        aksiBaris.forEach(function (aksi) {
            aksi.classList.remove('d-none');
        });

        perbaruiJumlah();
    });

    pilihSemua.addEventListener('change', function () {
        checkboxModal.forEach(function (checkbox) {
            checkbox.checked = pilihSemua.checked;
        });

        perbaruiJumlah();
    });

    checkboxModal.forEach(function (checkbox) {
        checkbox.addEventListener('change', perbaruiJumlah);
    });

    perbaruiJumlah();
});
</script>
@endif

@endsection
