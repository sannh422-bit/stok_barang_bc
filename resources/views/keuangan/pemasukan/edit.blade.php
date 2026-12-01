@extends('layouts.app')

@section('title', 'Edit Pemasukan')

@section('content')

<div class="container-fluid">

    <div class="mb-4">
        <h3 class="fw-bold mb-1">Edit Pemasukan</h3>
        <p class="text-muted mb-0">Perbarui data pemasukan.</p>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body">

            <form action="{{ route('pemasukan.update', $pemasukan->id) }}" method="POST">
                @csrf
                @method('PUT')

                <input type="hidden" name="jenis_pemasukan" value="lainnya">

                <div class="mb-3">
                    <label class="form-label">Jenis Pemasukan</label>
                    <input type="text" class="form-control" value="Lainnya" readonly>
                </div>

                <div class="mb-3">
                    <label class="form-label">Nama Pemasukan <span class="text-danger">*</span></label>
                    <input
                        type="text"
                        name="nama_pemasukan"
                        class="form-control @error('nama_pemasukan') is-invalid @enderror"
                        value="{{ old('nama_pemasukan', $pemasukan->nama_pemasukan) }}"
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
                        min="1"
                        step="0.01"
                        value="{{ old('nominal', $pemasukan->nominal) }}"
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
                        value="{{ old('tanggal', \Carbon\Carbon::parse($pemasukan->tanggal)->format('Y-m-d')) }}"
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
                        rows="3">{{ old('keterangan', $pemasukan->keterangan) }}</textarea>

                    @error('keterangan')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('pemasukan.index') }}" class="btn btn-secondary">
                        <i class="bi bi-arrow-left me-1"></i> Kembali
                    </a>

                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save me-1"></i> Simpan Perubahan
                    </button>
                </div>

            </form>

        </div>
    </div>

</div>

@endsection
