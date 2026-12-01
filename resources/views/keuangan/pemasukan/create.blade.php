@extends('layouts.app')

@section('title', 'Tambah Pemasukan')

@section('content')

<div class="container-fluid">

    <div class="mb-4">
        <h3 class="fw-bold mb-1">Tambah Pemasukan</h3>
        <p class="text-muted mb-0">Tambahkan data pemasukan baru.</p>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body">

            <form action="{{ route('pemasukan.store') }}" method="POST">
                @csrf

                <input type="hidden" name="jenis_pemasukan" value="lainnya">

                <div class="mb-3">
                    <label class="form-label">Jenis Pemasukan</label>
                    <input type="text" class="form-control" value="Lainnya" readonly>
                    <small class="text-muted">
                        Pemasukan penjualan akan tercatat otomatis dari transaksi Barang Keluar.
                    </small>
                </div>

                <div class="mb-3">
                    <label class="form-label">Nama Pemasukan <span class="text-danger">*</span></label>
                    <input
                        type="text"
                        name="nama_pemasukan"
                        class="form-control @error('nama_pemasukan') is-invalid @enderror"
                        placeholder="Contoh: Pendapatan tambahan"
                        value="{{ old('nama_pemasukan') }}"
                        required>

                    @error('nama_pemasukan')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Nominal <span class="text-danger">*</span></label>
                    <input
                        type="number"
                        name="nominal"
                        class="form-control @error('nominal') is-invalid @enderror"
                        placeholder="Masukkan nominal pemasukan"
                        min="1"
                        step="0.01"
                        value="{{ old('nominal') }}"
                        required>

                    @error('nominal')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Tanggal <span class="text-danger">*</span></label>
                    <input
                        type="date"
                        name="tanggal"
                        class="form-control @error('tanggal') is-invalid @enderror"
                        value="{{ old('tanggal', date('Y-m-d')) }}"
                        required>

                    @error('tanggal')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Keterangan</label>
                    <textarea
                        name="keterangan"
                        class="form-control @error('keterangan') is-invalid @enderror"
                        rows="3"
                        placeholder="Masukkan keterangan jika ada">{{ old('keterangan') }}</textarea>

                    @error('keterangan')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <hr>

                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save me-2"></i>
                    Simpan
                </button>

                <a href="{{ route('pemasukan.index') }}" class="btn btn-secondary">
                    Kembali
                </a>

            </form>

        </div>
    </div>

</div>

@endsection
