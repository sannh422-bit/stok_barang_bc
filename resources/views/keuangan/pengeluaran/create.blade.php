@extends('layouts.app')

@section('title', 'Tambah Pengeluaran')

@section('content')

<div class="container-fluid">

    {{-- Header --}}
    <div class="mb-4">
        <h3 class="fw-bold mb-1">Tambah Pengeluaran</h3>
        <p class="text-muted mb-0">
            Catat pengeluaran operasional Business Center.
        </p>
    </div>

    <div class="card border-0 shadow-sm">

        <div class="card-header bg-white py-3">
            <h5 class="mb-0 fw-semibold">Form Tambah Pengeluaran</h5>
        </div>

        <div class="card-body">

            <form action="{{ route('pengeluaran.store') }}" method="POST">

                @csrf

                <div class="row">

                    {{-- Jenis Pengeluaran --}}
                    <div class="col-md-6 mb-3">

                        <label for="jenis_pengeluaran" class="form-label">
                            Jenis Pengeluaran <span class="text-danger">*</span>
                        </label>

                        <select
                            name="jenis_pengeluaran"
                            id="jenis_pengeluaran"
                            class="form-select @error('jenis_pengeluaran') is-invalid @enderror"
                            required>

                            <option value="">-- Pilih Jenis Pengeluaran --</option>

                            <option value="operasional" {{ old('jenis_pengeluaran') == 'operasional' ? 'selected' : '' }}>
                                Operasional
                            </option>

                            <option value="lainnya" {{ old('jenis_pengeluaran') == 'lainnya' ? 'selected' : '' }}>
                                Lainnya
                            </option>

                        </select>

                        @error('jenis_pengeluaran')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>

                    {{-- Nama Pengeluaran --}}
                    <div class="col-md-6 mb-3">

                        <label for="nama_pengeluaran" class="form-label">
                            Nama Pengeluaran <span class="text-danger">*</span>
                        </label>

                        <input
                            type="text"
                            name="nama_pengeluaran"
                            id="nama_pengeluaran"
                            class="form-control @error('nama_pengeluaran') is-invalid @enderror"
                            placeholder="Contoh: Pembayaran listrik"
                            value="{{ old('nama_pengeluaran') }}"
                            required>

                        @error('nama_pengeluaran')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>

                    {{-- Nominal --}}
                    <div class="col-md-6 mb-3">

                        <label for="nominal" class="form-label">
                            Nominal Pengeluaran <span class="text-danger">*</span>
                        </label>

                        <div class="input-group">
                            <span class="input-group-text">Rp</span>

                            <input
                                type="number"
                                name="nominal"
                                id="nominal"
                                class="form-control @error('nominal') is-invalid @enderror"
                                placeholder="Masukkan nominal"
                                value="{{ old('nominal') }}"
                                min="1"
                                step="0.01"
                                required>
                        </div>

                        @error('nominal')
                            <div class="invalid-feedback d-block">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>

                    {{-- Tanggal --}}
                    <div class="col-md-6 mb-3">

                        <label for="tanggal" class="form-label">
                            Tanggal Pengeluaran <span class="text-danger">*</span>
                        </label>

                        <input
                            type="date"
                            name="tanggal"
                            id="tanggal"
                            class="form-control @error('tanggal') is-invalid @enderror"
                            value="{{ old('tanggal', date('Y-m-d')) }}"
                            required>

                        @error('tanggal')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>

                    {{-- Keterangan --}}
                    <div class="col-12 mb-3">

                        <label for="keterangan" class="form-label">
                            Keterangan
                        </label>

                        <textarea
                            name="keterangan"
                            id="keterangan"
                            rows="4"
                            class="form-control @error('keterangan') is-invalid @enderror"
                            placeholder="Tambahkan keterangan jika diperlukan">{{ old('keterangan') }}</textarea>

                        @error('keterangan')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>

                </div>

                <hr>

                {{-- Tombol --}}
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save me-2"></i>
                    Simpan
                </button>

                <a href="{{ route('pengeluaran.index') }}" class="btn btn-secondary">
                    Kembali
                </a>

            </form>

        </div>

    </div>

</div>

@endsection
