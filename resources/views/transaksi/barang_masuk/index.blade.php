@extends('layouts.app')

@section('title', 'Barang Masuk')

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
            <h3 class="fw-bold">Data Barang Masuk</h3>
            <p class="text-muted mb-0">
                Kelola transaksi barang masuk Business Center.
            </p>
        </div>

        <a href="{{ route('barang-masuk.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle me-2"></i>
            Tambah Barang Masuk
        </a>
    </div>

    {{-- Card --}}
    <div class="card border-0 shadow-sm">

        {{-- Pencarian dan Filter --}}
        <div class="card-body border-bottom">
            <form action="{{ route('barang-masuk.index') }}" method="GET">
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

                        <a href="{{ route('barang-masuk.index') }}"
                           class="btn btn-secondary"
                           title="Reset filter">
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
                        Pilih Barang Masuk
                    </button>
                </div>

                <div id="toolbarPilih" class="d-none align-items-center flex-wrap gap-2">
                    <span class="text-muted small me-2" id="jumlahDipilih">
                        0 transaksi dipilih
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
        @endif

        {{-- Form Hapus Massal --}}
        @if(auth()->user()->role === 'admin')
            <form
                action="{{ route('barang-masuk.bulk-destroy') }}"
                method="POST"
                id="formHapusMassal"
                onsubmit="return confirm('Pindahkan transaksi barang masuk yang dipilih ke Sampah? Stok dan pengeluaran terkait akan disesuaikan.')">

                @csrf
                @method('DELETE')

                <div id="inputTerpilih"></div>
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

                            <th width="60">No</th>
                            <th>Barang</th>
                            <th>Jumlah</th>
                            <th>Tanggal</th>
                            <th>Keterangan</th>
                            <th width="170" class="kolom-aksi">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                    @forelse($barangMasuks as $masuk)

                        <tr>
                            @if(auth()->user()->role === 'admin')
                                <td class="kolom-checkbox d-none text-center">
                                    <input
                                        type="checkbox"
                                        class="form-check-input checkbox-masuk"
                                        value="{{ $masuk->id }}">
                                </td>
                            @endif

                            <td>
                                {{ $barangMasuks->firstItem() + $loop->index }}
                            </td>

                            <td>
                                {{ $masuk->barang->nama_barang ?? '-' }}
                            </td>

                            <td>{{ $masuk->jumlah }}</td>

                            <td>
                                {{ \Carbon\Carbon::parse($masuk->tanggal)->format('d-m-Y') }}
                            </td>

                            <td>{{ $masuk->keterangan ?? '-' }}</td>

                            <td class="kolom-aksi">
                                <a href="{{ route('barang-masuk.edit', $masuk->id) }}"
                                   class="btn btn-warning btn-sm">
                                    <i class="bi bi-pencil-square"></i>
                                </a>

                                <form
                                    action="{{ route('barang-masuk.destroy', $masuk->id) }}"
                                    method="POST"
                                    class="d-inline">

                                    @csrf
                                    @method('DELETE')

                                    <button
                                        class="btn btn-danger btn-sm"
                                        onclick="return confirm('Hapus data ini?')">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="{{ auth()->user()->role === 'admin' ? 7 : 6 }}"
                                class="text-center py-5">
                                Data barang masuk tidak ditemukan.
                            </td>
                        </tr>
                    @endforelse
                    </tbody>

                </table>

            </div>
        </div>

        {{-- Informasi dan Pagination --}}
        @if($barangMasuks->total() > 0)
            <div class="card-body border-top">

                <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">

                    <small class="text-muted">
                        Menampilkan
                        {{ $barangMasuks->firstItem() }}
                        sampai
                        {{ $barangMasuks->lastItem() }}
                        dari
                        {{ $barangMasuks->total() }}
                        data barang masuk
                    </small>

                    @if($barangMasuks->lastPage() > 1)
                        <nav aria-label="Navigasi halaman">
                            <ul class="pagination mb-0">

                                @foreach($barangMasuks->getUrlRange(1, $barangMasuks->lastPage()) as $page => $url)
                                    <li class="page-item {{ $barangMasuks->currentPage() == $page ? 'active' : '' }}">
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
    const inputTerpilih = document.getElementById('inputTerpilih');

    const checkboxes = document.querySelectorAll('.checkbox-masuk');
    const kolomCheckbox = document.querySelectorAll('.kolom-checkbox');
    const kolomAksi = document.querySelectorAll('.kolom-aksi');

    function perbaruiPilihan() {
        const terpilih = document.querySelectorAll('.checkbox-masuk:checked');
        const jumlah = terpilih.length;

        jumlahDipilih.textContent = jumlah + ' transaksi dipilih';
        btnHapusMassal.disabled = jumlah === 0;

        pilihSemua.checked = checkboxes.length > 0 && jumlah === checkboxes.length;
        pilihSemua.indeterminate = jumlah > 0 && jumlah < checkboxes.length;

        inputTerpilih.innerHTML = '';

        terpilih.forEach(checkbox => {
            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = 'ids[]';
            input.value = checkbox.value;
            inputTerpilih.appendChild(input);
        });
    }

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
