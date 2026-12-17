@extends('layouts.app')

@section('title', 'Import Barang')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="mb-1">Import Data Barang</h4>
            <p class="text-muted mb-0">Import data barang beserta gambar melalui Excel dan ZIP.</p>
        </div>

    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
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
        <div class="alert alert-danger">
            <strong>Import gagal:</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">

            <div class="mb-4">
                <h5 class="mb-2">
                    <i class="bi bi-file-earmark-excel text-success me-2"></i>
                    1. Siapkan File Excel
                </h5>

                <p class="text-muted">
                    Gunakan template Excel agar susunan kolom sesuai dengan format import.
                </p>

                <a href="{{ route('barang.template') }}" class="btn btn-success">
                    <i class="bi bi-download me-1"></i> Download Template Excel
                </a>
            </div>

            <hr>

            <div class="mb-4">
                <h5 class="mb-2">
                    <i class="bi bi-images text-primary me-2"></i>
                    2. Siapkan ZIP Gambar (Opsional)
                </h5>

                <p class="text-muted mb-2">
                    Masukkan semua gambar barang ke dalam satu file ZIP.
                    Nama setiap gambar harus sama dengan <strong>kode_barang</strong> pada Excel.
                </p>

                <div class="bg-light rounded p-3">
                    <strong>Contoh nama gambar:</strong>
                    <ul class="mb-0 mt-2">
                        <li>BRG001.jpg</li>
                        <li>BRG002.png</li>
                        <li>BRG003.jpeg</li>
                        <li>BRG004.webp</li>
                    </ul>
                </div>

                <small class="text-muted d-block mt-2">
                    Format gambar yang didukung: JPG, JPEG, PNG, dan WEBP.
                    Gambar yang tidak ditemukan akan dilewati tanpa menggagalkan import.
                </small>
            </div>

            <hr>

            <form action="{{ route('barang.import') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="mb-4">
                    <label for="file" class="form-label fw-semibold">
                        File Excel <span class="text-danger">*</span>
                    </label>

                    <input
                        type="file"
                        name="file"
                        id="file"
                        class="form-control"
                        accept=".xlsx,.xls,.csv"
                        required
                    >

                    <small class="text-muted">Format XLSX, XLS, atau CSV. Maksimal 5 MB.</small>
                </div>

                <div class="mb-4">
                    <label for="file_gambar" class="form-label fw-semibold">
                        File ZIP Gambar (Opsional)
                    </label>

                    <input
                        type="file"
                        name="file_gambar"
                        id="file_gambar"
                        class="form-control"
                        accept=".zip"
                    >

                    <small class="text-muted">Format ZIP. Maksimal 20 MB.</small>
                </div>

                <div class="alert alert-info">
                    <i class="bi bi-info-circle me-2"></i>
                    ZIP boleh dikosongkan jika belum memiliki gambar. Data barang tetap akan diimport.
                </div>

                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-upload me-1"></i> Import Barang
                </button>

                <a href="{{ route('barang.index') }}" class="btn btn-light">
                    Batal
                </a>
            </form>

        </div>
    </div>
</div>
@endsection
