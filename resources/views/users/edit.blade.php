@extends('layouts.app')

@section('title', 'Edit Pengguna')

@section('content')

<div class="container-fluid">

    {{-- HEADER --}}
    <div class="mb-4">
        <h3 class="fw-bold mb-1">Edit Pengguna</h3>
        <p class="text-muted mb-0">
            Perbarui informasi akun pengguna.
        </p>
    </div>

    {{-- ERROR VALIDASI --}}
    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show">

            <strong>Terjadi kesalahan:</strong>

            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>

            <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert">
            </button>

        </div>
    @endif

    {{-- FORM EDIT --}}
    <div class="card border-0 shadow-sm">

        <div class="card-header bg-white py-3">
            <h5 class="fw-bold mb-0">
                <i class="bi bi-person-gear me-2"></i>
                Form Edit Pengguna
            </h5>
        </div>

        <div class="card-body">

            <form action="{{ route('users.update', $user->id) }}"
                  method="POST">

                @csrf
                @method('PUT')

                {{-- NAMA --}}
                <div class="mb-3">

                    <label for="name" class="form-label fw-semibold">
                        Nama Pengguna
                    </label>

                    <input type="text"
                           name="name"
                           id="name"
                           class="form-control @error('name') is-invalid @enderror"
                           value="{{ old('name', $user->name) }}"
                           placeholder="Masukkan nama pengguna"
                           required>

                    @error('name')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror

                </div>

                {{-- EMAIL --}}
                <div class="mb-3">

                    <label for="email" class="form-label fw-semibold">
                        Email
                    </label>

                    <input type="email"
                           name="email"
                           id="email"
                           class="form-control @error('email') is-invalid @enderror"
                           value="{{ old('email', $user->email) }}"
                           placeholder="Masukkan email"
                           required>

                    @error('email')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror

                </div>

                {{-- ROLE --}}
                <div class="mb-3">

                    <label class="form-label fw-semibold">
                        Hak Akses
                    </label>

                    <input type="text"
                           class="form-control"
                           value="User"
                           readonly>

                    <small class="text-muted">
                        Hak akses akun User tidak dapat diubah melalui halaman ini.
                    </small>

                </div>

                <hr>

                <h6 class="fw-bold mb-3">
                    Ubah Password
                </h6>

                <p class="text-muted small">
                    Kosongkan password jika tidak ingin menggantinya.
                </p>

                {{-- PASSWORD --}}
                <div class="mb-3">

                    <label for="password" class="form-label fw-semibold">
                        Password Baru
                    </label>

                    <input type="password"
                           name="password"
                           id="password"
                           class="form-control @error('password') is-invalid @enderror"
                           placeholder="Masukkan password baru">

                    @error('password')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror

                </div>

                {{-- KONFIRMASI PASSWORD --}}
                <div class="mb-4">

                    <label for="password_confirmation"
                           class="form-label fw-semibold">
                        Konfirmasi Password Baru
                    </label>

                    <input type="password"
                           name="password_confirmation"
                           id="password_confirmation"
                           class="form-control"
                           placeholder="Ulangi password baru">

                </div>

                <hr>

                {{-- TOMBOL --}}
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save me-2"></i>
                    Simpan
                </button>

                <a href="{{ route('users.index') }}" class="btn btn-secondary">
                    Kembali
                </a>

            </form>

        </div>

    </div>

</div>

@endsection
