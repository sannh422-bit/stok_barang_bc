@extends('layouts.app')

@section('title', 'Data Kategori')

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

    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>
            <h3 class="fw-bold mb-1">Data Kategori</h3>
            <p class="text-muted mb-0">
                Kelola seluruh kategori barang Business Center.
            </p>
        </div>

        @if(auth()->user()->role === 'admin')
            <a href="{{ route('kategori.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-circle me-2"></i>
                Tambah Kategori
            </a>
        @endif

    </div>

    {{-- Card --}}
    <div class="card border-0 shadow-sm">

        {{-- Pencarian --}}
        <div class="card-body border-bottom">
            <form action="{{ route('kategori.index') }}" method="GET">
                <div class="row g-2">

                    <div class="col-md-10">
                        <input
                            type="text"
                            name="search"
                            class="form-control"
                            placeholder="Cari nama kategori..."
                            value="{{ request('search') }}">
                    </div>

                    <div class="col-md-2 d-flex gap-2">
                        <button type="submit" class="btn btn-primary flex-fill">
                            <i class="bi bi-search"></i>
                            Cari
                        </button>

                        <a href="{{ route('kategori.index') }}"
                           class="btn btn-secondary"
                           title="Reset Filter">
                            <i class="bi bi-arrow-counterclockwise"></i>
                        </a>
                    </div>

                </div>
            </form>
        </div>

        {{-- Toolbar Pilih Massal --}}
        @if(auth()->user()->role === 'admin')
            <div class="card-body border-bottom d-flex justify-content-end align-items-center flex-wrap gap-2">

                <div id="toolbarNormal">
                    <button type="button" class="btn btn-outline-primary" id="btnModePilih">
                        <i class="bi bi-check2-square me-1"></i>
                        Pilih Kategori
                    </button>
                </div>

                <div id="toolbarPilih" class="d-none align-items-center flex-wrap gap-2">

                    <span class="text-muted small me-2" id="jumlahDipilih">
                        0 kategori dipilih
                    </span>

                    <button type="submit"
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
        @endif

        {{-- Form Hapus Massal --}}
        @if(auth()->user()->role === 'admin')
            <form
                action="{{ route('kategori.bulk-destroy') }}"
                method="POST"
                id="formHapusMassal"
                onsubmit="return confirm('Pindahkan kategori yang dipilih ke Sampah?')">

                @csrf
                @method('DELETE')

                <div id="inputKategoriTerpilih"></div>

            </form>
        @endif

        {{-- Tabel --}}
        <div class="card-body p-0">

            <div class="table-responsive">

                <table class="table table-hover align-middle mb-0">

                    <thead class="table-light">
                        <tr>
                            @if(auth()->user()->role === 'admin')
                                <th width="50" class="kolom-checkbox d-none text-center">
                                    <input type="checkbox" class="form-check-input" id="pilihSemua">
                                </th>
                            @endif

                            <th width="80">No</th>
                            <th>Nama Kategori</th>
                            <th>Deskripsi</th>

                            @if(auth()->user()->role === 'admin')
                                <th width="180" class="kolom-aksi">Aksi</th>
                            @endif
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($kategoris as $kategori)

                            <tr>

                                @if(auth()->user()->role === 'admin')
                                    <td class="kolom-checkbox d-none text-center">
                                        <input
                                            type="checkbox"
                                            class="form-check-input checkbox-kategori"
                                            value="{{ $kategori->id }}">
                                    </td>
                                @endif

                                <td>
                                    {{ $kategoris->firstItem() + $loop->index }}
                                </td>

                                <td>
                                    {{ $kategori->nama_kategori }}
                                </td>

                                <td>
                                    {{ $kategori->deskripsi ?? '-' }}
                                </td>

                                @if(auth()->user()->role === 'admin')
                                    <td class="kolom-aksi">

                                        <a
                                            href="{{ route('kategori.edit', $kategori->id) }}"
                                            class="btn btn-warning btn-sm">
                                            <i class="bi bi-pencil-square"></i>
                                        </a>

                                        <form
                                            action="{{ route('kategori.destroy', $kategori->id) }}"
                                            method="POST"
                                            class="d-inline">

                                            @csrf
                                            @method('DELETE')

                                            <button
                                                type="submit"
                                                class="btn btn-danger btn-sm"
                                                onclick="return confirm('Hapus kategori ini?')">
                                                <i class="bi bi-trash"></i>
                                            </button>

                                        </form>

                                    </td>
                                @endif

                            </tr>

                        @empty

                            <tr>
                                <td colspan="{{ auth()->user()->role === 'admin' ? 5 : 3 }}"
                                    class="text-center py-5">
                                    Data kategori tidak ditemukan.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

        {{-- Pagination --}}
        @if($kategoris->total() > 0)

            <div class="card-body border-top">

                <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">

                    <small class="text-muted">
                        Menampilkan {{ $kategoris->firstItem() }}
                        sampai {{ $kategoris->lastItem() }}
                        dari {{ $kategoris->total() }} data kategori
                    </small>

                    @if($kategoris->lastPage() > 1)

                        <nav aria-label="Navigasi halaman">
                            <ul class="pagination mb-0">

                                @foreach($kategoris->getUrlRange(1, $kategoris->lastPage()) as $page => $url)

                                    <li class="page-item {{ $kategoris->currentPage() == $page ? 'active' : '' }}">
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
    const toolbarNormal = document.getElementById('toolbarNormal');
    const toolbarPilih = document.getElementById('toolbarPilih');
    const jumlahDipilih = document.getElementById('jumlahDipilih');
    const btnHapusMassal = document.getElementById('btnHapusMassal');
    const pilihSemua = document.getElementById('pilihSemua');
    const formHapusMassal = document.getElementById('formHapusMassal');
    const inputKategoriTerpilih = document.getElementById('inputKategoriTerpilih');

    const checkboxes = document.querySelectorAll('.checkbox-kategori');
    const kolomCheckbox = document.querySelectorAll('.kolom-checkbox');
    const kolomAksi = document.querySelectorAll('.kolom-aksi');

    function aktifkanModePilih() {
        kolomCheckbox.forEach(el => el.classList.remove('d-none'));
        kolomAksi.forEach(el => el.classList.add('d-none'));

        toolbarNormal.classList.add('d-none');
        toolbarPilih.classList.remove('d-none');
        toolbarPilih.classList.add('d-flex');

        perbaruiPilihan();
    }

    function nonaktifkanModePilih() {
        kolomCheckbox.forEach(el => el.classList.add('d-none'));
        kolomAksi.forEach(el => el.classList.remove('d-none'));

        toolbarNormal.classList.remove('d-none');
        toolbarPilih.classList.add('d-none');
        toolbarPilih.classList.remove('d-flex');

        checkboxes.forEach(checkbox => checkbox.checked = false);
        pilihSemua.checked = false;

        perbaruiPilihan();
    }

    function perbaruiPilihan() {
        const terpilih = document.querySelectorAll('.checkbox-kategori:checked');
        const jumlah = terpilih.length;

        jumlahDipilih.textContent = jumlah + ' kategori dipilih';
        btnHapusMassal.disabled = jumlah === 0;

        pilihSemua.checked = checkboxes.length > 0 && jumlah === checkboxes.length;
        pilihSemua.indeterminate = jumlah > 0 && jumlah < checkboxes.length;

        inputKategoriTerpilih.innerHTML = '';

        terpilih.forEach(checkbox => {
            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = 'ids[]';
            input.value = checkbox.value;
            inputKategoriTerpilih.appendChild(input);
        });
    }

    btnModePilih.addEventListener('click', aktifkanModePilih);
    btnBatalPilih.addEventListener('click', nonaktifkanModePilih);

    checkboxes.forEach(checkbox => {
        checkbox.addEventListener('change', perbaruiPilihan);
    });

    pilihSemua.addEventListener('change', function () {
        checkboxes.forEach(checkbox => {
            checkbox.checked = pilihSemua.checked;
        });

        perbaruiPilihan();
    });

});
</script>
@endif

@endsection
