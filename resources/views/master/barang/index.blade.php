@extends('layouts.app')

@section('title', 'Data Barang')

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

    {{-- HASIL IMPORT --}}
    @if(session('import_result'))
        @php
            $hasilImport = session('import_result');
        @endphp

        <div class="alert {{ $hasilImport['gagal'] > 0 ? 'alert-warning' : 'alert-success' }} alert-dismissible fade show">
            <h6 class="fw-bold mb-2">
                <i class="bi bi-file-earmark-spreadsheet me-2"></i>
                Hasil Import Data Barang
            </h6>

            <div>
                Berhasil ditambahkan:
                <strong>{{ $hasilImport['berhasil'] }} barang</strong>
            </div>

            <div>
                Gagal ditambahkan:
                <strong>{{ $hasilImport['gagal'] }} barang</strong>
            </div>

            @if(!empty($hasilImport['errors']))
                <hr>
                <h6 class="fw-bold">Detail Data yang Gagal:</h6>

                <div class="table-responsive">
                    <table class="table table-sm table-bordered bg-white mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Baris Excel</th>
                                <th>Kode Barang</th>
                                <th>Keterangan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($hasilImport['errors'] as $error)
                                <tr>
                                    <td>{{ $error['baris'] }}</td>
                                    <td>{{ $error['kode'] }}</td>
                                    <td>{{ $error['pesan'] }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif

            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- HEADER --}}
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div>
            <h3 class="fw-bold mb-1">Data Barang</h3>
            <p class="text-muted mb-0">
                Kelola seluruh data barang Business Center.
            </p>
        </div>

        @if(auth()->user()->role === 'admin')
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('barang.template') }}" class="btn btn-outline-success">
                    <i class="bi bi-file-earmark-arrow-down me-1"></i>
                    Download Template
                </a>

                <a href="{{ route('barang.import.form') }}" class="btn btn-success">
                    <i class="bi bi-file-earmark-arrow-up me-1"></i>
                    Import Excel
                </a>

                <a href="{{ route('barang.export') }}" class="btn btn-outline-primary">
                    <i class="bi bi-file-earmark-excel me-1"></i>
                    Export Excel
                </a>

                <a href="{{ route('barang.create') }}" class="btn btn-primary">
                    <i class="bi bi-plus-circle me-1"></i>
                    Tambah Barang
                </a>
            </div>
        @endif
    </div>

    <div class="card border-0 shadow-sm">

        {{-- PENCARIAN DAN FILTER --}}
        <div class="card-body border-bottom">
            <form action="{{ route('barang.index') }}" method="GET">
                <div class="row g-2">
                    <div class="col-md-4">
                        <input
                            type="text"
                            name="search"
                            class="form-control"
                            placeholder="Cari kode atau nama barang..."
                            value="{{ request('search') }}">
                    </div>

                    <div class="col-md-3">
                        <select name="kategori_id" class="form-select">
                            <option value="">Semua Kategori</option>
                            @foreach($kategoris as $kategori)
                                <option
                                    value="{{ $kategori->id }}"
                                    {{ request('kategori_id') == $kategori->id ? 'selected' : '' }}>
                                    {{ $kategori->nama_kategori }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-3">
                        <select name="supplier_id" class="form-select">
                            <option value="">Semua Supplier</option>
                            @foreach($suppliers as $supplier)
                                <option
                                    value="{{ $supplier->id }}"
                                    {{ request('supplier_id') == $supplier->id ? 'selected' : '' }}>
                                    {{ $supplier->nama_supplier }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-2 d-flex gap-2">
                        <button type="submit" class="btn btn-primary flex-fill">
                            <i class="bi bi-search"></i>
                            Cari
                        </button>

                        <a href="{{ route('barang.index') }}"
                           class="btn btn-secondary"
                           title="Reset Filter">
                            <i class="bi bi-arrow-counterclockwise"></i>
                        </a>
                    </div>
                </div>
            </form>
        </div>

        {{-- TABEL BARANG --}}
        <div class="card-body p-0">

            @if(auth()->user()->role === 'admin' && $barangs->count() > 0)
                <div class="card-body border-bottom d-flex justify-content-end align-items-center flex-wrap gap-2">

                    <button type="button" class="btn btn-outline-danger" id="tombolModePilih">
                        <i class="bi bi-check2-square me-1"></i>
                        Pilih Barang
                    </button>

                    <div id="areaAksiMassal" class="d-none align-items-center flex-wrap gap-2">
                        <span class="fw-semibold">
                            <span id="jumlahDipilih">0</span> barang dipilih
                        </span>

                        <button type="submit"
                                form="formHapusMassal"
                                class="btn btn-danger"
                                id="tombolHapusMassal"
                                disabled>
                            <i class="bi bi-trash me-1"></i>
                            Pindahkan ke Sampah
                        </button>

                        <button type="button" class="btn btn-secondary" id="tombolBatalPilih">
                            Batal
                        </button>
                    </div>
                </div>
            @endif

            {{-- FORM HAPUS MASSAL --}}
            @if(auth()->user()->role === 'admin')
                <form action="{{ route('barang.bulk-destroy') }}"
                      method="POST"
                      id="formHapusMassal">
                    @csrf
                    @method('DELETE')
                </form>
            @endif

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            @if(auth()->user()->role === 'admin')
                                <th class="kolom-pilihan d-none text-center" width="45">
                                    <input type="checkbox"
                                           class="form-check-input"
                                           id="pilihSemua"
                                           title="Pilih Semua">
                                </th>
                            @endif

                            <th>No</th>
                            <th>Gambar</th>
                            <th>Kode</th>
                            <th>Nama Barang</th>
                            <th>Kategori</th>
                            <th>Supplier</th>
                            <th>Stok</th>
                            <th>Harga Beli</th>
                            <th>Harga Jual</th>

                            @if(auth()->user()->role === 'admin')
                                <th width="170">Aksi</th>
                            @endif
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($barangs as $barang)
                            <tr>
                                @if(auth()->user()->role === 'admin')
                                    <td class="kolom-pilihan d-none text-center">
                                        <input type="checkbox"
                                               class="form-check-input checkbox-barang"
                                               name="ids[]"
                                               value="{{ $barang->id }}"
                                               form="formHapusMassal">
                                    </td>
                                @endif

                                <td>{{ $barangs->firstItem() + $loop->index }}</td>

                                <td>
                                    @if($barang->gambar)
                                        <img
                                            src="{{ route('gambar-barang.show', ['filename' => basename($barang->gambar)]) }}"
                                            alt="{{ $barang->nama_barang }}"
                                            width="55"
                                            height="55"
                                            class="rounded border"
                                            style="object-fit: cover;">
                                    @else
                                        <div class="bg-light border rounded d-flex align-items-center justify-content-center"
                                             style="width: 55px; height: 55px;">
                                            <i class="bi bi-image text-muted fs-4"></i>
                                        </div>
                                    @endif
                                </td>

                                <td>{{ $barang->kode_barang }}</td>
                                <td>{{ $barang->nama_barang }}</td>
                                <td>{{ $barang->kategori->nama_kategori ?? '-' }}</td>
                                <td>{{ $barang->supplier->nama_supplier ?? '-' }}</td>
                                <td>{{ $barang->stok }}</td>

                                <td>
                                    Rp {{ number_format($barang->harga_beli, 0, ',', '.') }}
                                </td>

                                <td>
                                    Rp {{ number_format($barang->harga_jual, 0, ',', '.') }}
                                </td>

                                @if(auth()->user()->role === 'admin')
                                    <td class="kolom-aksi">
                                        <a
                                            href="{{ route('barang.edit', [
                                                'barang' => $barang->id,
                                                'page' => $barangs->currentPage()
                                            ]) }}"
                                            class="btn btn-warning btn-sm">
                                            <i class="bi bi-pencil-square"></i>
                                        </a>

                                        <form action="{{ route('barang.destroy', $barang->id) }}"
                                              method="POST"
                                              class="d-inline">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="btn btn-danger btn-sm"
                                                    onclick="return confirm('Hapus barang ini?')">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                @endif
                            </tr>
                        @empty
                            <tr>
                                <td colspan="{{ auth()->user()->role === 'admin' ? 10 : 9 }}"
                                    class="text-center py-5">
                                    Data barang tidak ditemukan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- PAGINATION --}}
        @if($barangs->total() > 0)
            <div class="card-body border-top">
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                    <small class="text-muted">
                        Menampilkan {{ $barangs->firstItem() }}
                        sampai {{ $barangs->lastItem() }}
                        dari {{ $barangs->total() }} data barang
                    </small>

                    @if($barangs->lastPage() > 1)
                        <nav aria-label="Navigasi halaman">
                            <ul class="pagination mb-0">
                                @foreach($barangs->getUrlRange(1, $barangs->lastPage()) as $page => $url)
                                    <li class="page-item {{ $barangs->currentPage() == $page ? 'active' : '' }}">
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
    const tombolModePilih = document.getElementById('tombolModePilih');
    const tombolBatalPilih = document.getElementById('tombolBatalPilih');
    const areaAksiMassal = document.getElementById('areaAksiMassal');
    const kolomPilihan = document.querySelectorAll('.kolom-pilihan');
    const kolomAksi = document.querySelectorAll('.kolom-aksi');
    const pilihSemua = document.getElementById('pilihSemua');
    const checkboxes = document.querySelectorAll('.checkbox-barang');
    const jumlahDipilih = document.getElementById('jumlahDipilih');
    const tombolHapus = document.getElementById('tombolHapusMassal');
    const formHapus = document.getElementById('formHapusMassal');

    function perbaruiPilihan() {
        const terpilih = document.querySelectorAll('.checkbox-barang:checked').length;

        jumlahDipilih.textContent = terpilih;
        tombolHapus.disabled = terpilih === 0;

        if (pilihSemua) {
            pilihSemua.checked = checkboxes.length > 0 && terpilih === checkboxes.length;
            pilihSemua.indeterminate = terpilih > 0 && terpilih < checkboxes.length;
        }
    }

    function aktifkanModePilih() {
        kolomPilihan.forEach(kolom => kolom.classList.remove('d-none'));
        kolomAksi.forEach(kolom => kolom.classList.add('d-none'));

        tombolModePilih.classList.add('d-none');
        areaAksiMassal.classList.remove('d-none');
        areaAksiMassal.classList.add('d-flex');
    }

    function batalkanModePilih() {
        checkboxes.forEach(checkbox => checkbox.checked = false);

        if (pilihSemua) {
            pilihSemua.checked = false;
            pilihSemua.indeterminate = false;
        }

        kolomPilihan.forEach(kolom => kolom.classList.add('d-none'));
        kolomAksi.forEach(kolom => kolom.classList.remove('d-none'));

        tombolModePilih.classList.remove('d-none');
        areaAksiMassal.classList.add('d-none');
        areaAksiMassal.classList.remove('d-flex');

        perbaruiPilihan();
    }

    tombolModePilih?.addEventListener('click', aktifkanModePilih);
    tombolBatalPilih?.addEventListener('click', batalkanModePilih);

    pilihSemua?.addEventListener('change', function () {
        checkboxes.forEach(checkbox => checkbox.checked = pilihSemua.checked);
        perbaruiPilihan();
    });

    checkboxes.forEach(checkbox => {
        checkbox.addEventListener('change', perbaruiPilihan);
    });

    formHapus?.addEventListener('submit', function (event) {
        const terpilih = document.querySelectorAll('.checkbox-barang:checked').length;

        if (terpilih === 0) {
            event.preventDefault();
            alert('Pilih minimal satu barang terlebih dahulu.');
            return;
        }

        if (!confirm('Yakin ingin memindahkan ' + terpilih + ' barang ke Sampah?')) {
            event.preventDefault();
        }
    });

    perbaruiPilihan();
});
</script>
@endif

@endsection
