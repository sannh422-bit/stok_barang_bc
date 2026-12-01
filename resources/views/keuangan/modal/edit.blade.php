@extends('layouts.app')

@section('title', 'Edit Modal')

@section('content')

<div class="container-fluid">

    {{-- Header --}}
    <div class="mb-4">
        <h3 class="fw-bold mb-1">Edit Modal</h3>
        <p class="text-muted mb-0">
            Perbarui data pencatatan modal Business Center.
        </p>
    </div>

    <div class="card border-0 shadow-sm">

        <div class="card-header bg-white py-3">
            <h5 class="mb-0 fw-semibold">Form Edit Modal</h5>
        </div>

        <div class="card-body">

            <form action="{{ route('modal.update', $modal->id) }}" method="POST">

                @csrf
                @method('PUT')

                <div class="row">

                    {{-- Nominal --}}
                    <div class="col-md-6 mb-3">

                        <label for="nominal" class="form-label">
                            Nominal Modal <span class="text-danger">*</span>
                        </label>

                        <div class="input-group">
                            <span class="input-group-text">Rp</span>

                            <input
                                type="number"
                                name="nominal"
                                id="nominal"
                                class="form-control @error('nominal') is-invalid @enderror"
                                value="{{ old('nominal', $modal->nominal) }}"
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
                            Tanggal Modal <span class="text-danger">*</span>
                        </label>

                        <input
                            type="date"
                            name="tanggal"
                            id="tanggal"
                            class="form-control @error('tanggal') is-invalid @enderror"
                            value="{{ old('tanggal', $modal->tanggal->format('Y-m-d')) }}"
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
                            placeholder="Masukkan keterangan modal">{{ old('keterangan', $modal->keterangan) }}</textarea>

                        @error('keterangan')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>

                </div>

                {{-- Tombol --}}
                <div class="d-flex justify-content-end gap-2">

                    <a href="{{ route('modal.index') }}"
                       class="btn btn-secondary">
                        <i class="bi bi-arrow-left me-1"></i>
                        Kembali
                    </a>

                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save me-1"></i>
                        Perbarui Modal
                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

@endsection
