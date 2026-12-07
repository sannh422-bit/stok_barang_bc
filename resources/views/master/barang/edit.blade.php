@extends('layouts.app')

@section('title', 'Edit Barang')

@section('content')

<div class="container-fluid">

    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold">Edit Barang</h3>
            <p class="text-muted mb-0">
                Ubah data barang Business Center.
            </p>
        </div>
    </div>

    {{-- Card --}}
    <div class="card shadow-sm border-0">
        <div class="card-body">

            <form action="{{ route('barang.update', $barang->id) }}"
                  method="POST"
                  enctype="multipart/form-data">

                @csrf
                @method('PUT')

                {{-- Hanya simpan nomor halaman --}}
                <input type="hidden" name="page" value="{{ request('page', 1) }}">

                <div class="row">

                    {{-- Kode Barang --}}
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Kode Barang</label>
                        <input
                            type="text"
                            name="kode_barang"
                            class="form-control @error('kode_barang') is-invalid @enderror"
                            value="{{ old('kode_barang', $barang->kode_barang) }}">

                        @error('kode_barang')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Nama Barang --}}
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Nama Barang</label>
                        <input
                            type="text"
                            name="nama_barang"
                            class="form-control @error('nama_barang') is-invalid @enderror"
                            value="{{ old('nama_barang', $barang->nama_barang) }}">

                        @error('nama_barang')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Kategori --}}
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Kategori</label>
                        <select
                            name="kategori_id"
                            class="form-select @error('kategori_id') is-invalid @enderror">

                            <option value="">Pilih Kategori</option>

                            @foreach($kategoris as $kategori)
                                <option
                                    value="{{ $kategori->id }}"
                                    {{ old('kategori_id', $barang->kategori_id) == $kategori->id ? 'selected' : '' }}>
                                    {{ $kategori->nama_kategori }}
                                </option>
                            @endforeach
                        </select>

                        @error('kategori_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Supplier --}}
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Supplier</label>
                        <select
                            name="supplier_id"
                            class="form-select @error('supplier_id') is-invalid @enderror">

                            <option value="">Pilih Supplier</option>

                            @foreach($suppliers as $supplier)
                                <option
                                    value="{{ $supplier->id }}"
                                    {{ old('supplier_id', $barang->supplier_id) == $supplier->id ? 'selected' : '' }}>
                                    {{ $supplier->nama_supplier }}
                                </option>
                            @endforeach
                        </select>

                        @error('supplier_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Stok --}}
                    <div class="col-md-3 mb-3">
                        <label class="form-label">Stok</label>
                        <input
                            type="number"
                            name="stok"
                            class="form-control @error('stok') is-invalid @enderror"
                            value="{{ old('stok', $barang->stok) }}">

                        @error('stok')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Satuan --}}
                    <div class="col-md-3 mb-3">
                        <label class="form-label">Satuan</label>
                        <input
                            type="text"
                            name="satuan"
                            class="form-control @error('satuan') is-invalid @enderror"
                            value="{{ old('satuan', $barang->satuan) }}">

                        @error('satuan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Harga Beli --}}
                    <div class="col-md-3 mb-3">
                        <label class="form-label">Harga Beli</label>
                        <input
                            type="number"
                            name="harga_beli"
                            class="form-control @error('harga_beli') is-invalid @enderror"
                            value="{{ old('harga_beli', $barang->harga_beli) }}">

                        @error('harga_beli')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Harga Jual --}}
                    <div class="col-md-3 mb-3">
                        <label class="form-label">Harga Jual</label>
                        <input
                            type="number"
                            name="harga_jual"
                            class="form-control @error('harga_jual') is-invalid @enderror"
                            value="{{ old('harga_jual', $barang->harga_jual) }}">

                        @error('harga_jual')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Gambar Barang --}}
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Gambar Barang</label>

                        <div class="mb-2">
                            <p class="text-muted mb-1">Gambar saat ini:</p>

                            @if($barang->gambar)
                                <img
                                    id="gambar-lama"
                                    src="{{ route('gambar-barang.show', ['filename' => basename($barang->gambar)]) }}"
                                    alt="{{ $barang->nama_barang }}"
                                    class="img-thumbnail"
                                    style="max-width: 180px; max-height: 180px; object-fit: cover;">
                            @else
                                <p class="text-muted">Belum ada gambar.</p>
                            @endif
                        </div>

                        <input
                            type="file"
                            name="gambar"
                            id="gambar"
                            accept=".jpg,.jpeg,.png,.webp"
                            class="form-control @error('gambar') is-invalid @enderror">

                        <small class="text-muted">
                            Kosongkan jika tidak ingin mengganti gambar. Maksimal 2 MB.
                        </small>

                        @error('gambar')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                        <div class="mt-3">
                            <p class="text-muted mb-1">Preview gambar baru:</p>

                            <img
                                id="preview-gambar"
                                src="#"
                                alt="Preview Gambar Baru"
                                class="img-thumbnail d-none"
                                style="max-width: 180px; max-height: 180px; object-fit: cover;">
                        </div>
                    </div>

                </div>

                <hr>

                <button type="submit" class="btn btn-warning">
                    <i class="bi bi-pencil-square me-2"></i>
                    Update
                </button>

                <a href="{{ route('barang.index', ['page' => request('page', 1)]) }}"
                   class="btn btn-secondary">
                    Kembali
                </a>

            </form>
        </div>
    </div>

</div>

@endsection

@push('scripts')
<script>
    document.getElementById('gambar').addEventListener('change', function(event) {
        const file = event.target.files[0];
        const preview = document.getElementById('preview-gambar');

        if (file) {
            preview.src = URL.createObjectURL(file);
            preview.classList.remove('d-none');
        } else {
            preview.src = '#';
            preview.classList.add('d-none');
        }
    });
</script>
@endpush