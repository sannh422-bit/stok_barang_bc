@extends('layouts.app')

@section('title', 'Import Data Barang')

@section('content')
<div class="container-fluid">

    {{-- HEADER --}}
    <div class="mb-4">
        <h3 class="fw-bold mb-1">Import Data Barang</h3>
        <p class="text-muted mb-0">
            Tambahkan banyak data barang sekaligus menggunakan file Excel.
        </p>
    </div>

    {{-- PETUNJUK --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <h5 class="fw-bold mb-3">
                <i class="bi bi-info-circle me-2 text-primary"></i>
                Petunjuk Import
            </h5>

            <ol class="mb-0">
                <li class="mb-2">
                    Download template Excel terlebih dahulu.
                    <a href="{{ route('barang.template') }}" class="fw-semibold">
                        Download Template
                    </a>
                </li>
                <li class="mb-2">
                    Isi data barang sesuai kolom yang tersedia.
                </li>
                <li class="mb-2">
                    Pastikan nama kategori dan supplier sudah terdaftar di sistem.
                </li>
                <li class="mb-2">
                    Kode barang tidak boleh sama dengan data yang sudah ada.
                </li>
                <li>
                    Simpan file dalam format XLSX, XLS, atau CSV.
                </li>
            </ol>

            <hr>

            <p class="text-muted small mb-0">
                <strong>Catatan:</strong> Import hanya menambahkan barang baru.
                Gambar barang tidak disertakan dan dapat ditambahkan melalui
                menu Edit Barang. Stok yang diimpor menjadi stok awal dan
                tidak membuat transaksi Barang Masuk.
            </p>
        </div>
    </div>

    {{-- FORM IMPORT --}}
    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <h5 class="fw-bold mb-3">Pilih File Excel</h5>

            @if ($errors->any())
                <div class="alert alert-danger">
                    @foreach ($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            <form action="{{ route('barang.import') }}"
                  method="POST"
                  enctype="multipart/form-data">

                @csrf

                <div class="mb-3">
                    <label for="file" class="form-label fw-semibold">
                        File Excel
                    </label>

                    <input type="file"
                           name="file"
                           id="file"
                           class="form-control"
                           accept=".xlsx,.xls,.csv"
                           required>

                    <small class="text-muted">
                        Format XLSX, XLS, atau CSV. Maksimal 5 MB.
                    </small>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-upload me-2"></i>
                        Import Sekarang
                    </button>

                    <a href="{{ route('barang.index') }}"
                       class="btn btn-secondary">
                        Kembali
                    </a>
                </div>

            </form>
        </div>
    </div>

</div>
@endsection
