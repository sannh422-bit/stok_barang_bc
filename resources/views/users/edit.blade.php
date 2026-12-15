@extends('layouts.app')

@section('title', 'Edit Pengguna')

@section('content')

<div class="container-fluid">

    {{-- HEADER --}}
    <div class="mb-4">
        <h2 class="mb-1">Edit Pengguna</h2>

        <p class="text-muted mb-0">
            Perbarui informasi akun pengguna.
        </p>
    </div>

    {{-- PESAN ERROR --}}
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">

            <i class="bi bi-exclamation-circle me-2"></i>
            {{ session('error') }}

            <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert">
            </button>

        </div>
    @endif

    {{-- ERROR VALIDASI --}}
    @if($errors->any())
        <div class="alert alert-danger">

            <strong>Terjadi kesalahan:</strong>

            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>

        </div>
    @endif

    {{-- FORM EDIT PENGGUNA --}}
    <div class="card border-0 shadow-sm">

        <div class="card-header bg-white py-3">

            <h5 class="mb-0 fw-bold">
                <i class="bi bi-person-gear me-2"></i>
                Form Edit Pengguna
            </h5>

        </div>

        <div class="card-body">

            <form action="{{ route('users.update', $user) }}"
                  method="POST">

                @csrf
                @method('PUT')

                {{-- NAMA PENGGUNA --}}
                <div class="mb-3">

                    <label for="name" class="form-label fw-semibold">
                        Nama Pengguna
                    </label>

                    <input
                        type="text"
                        id="name"
                        name="name"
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

                    <input
                        type="email"
                        id="email"
                        name="email"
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

                {{-- HAK AKSES --}}
                <div class="mb-3">

                    <label for="role" class="form-label fw-semibold">
                        Hak Akses
                    </label>

                    <select
                        id="role"
                        name="role"
                        class="form-select @error('role') is-invalid @enderror"
                        required>

                        <option value="admin"
                            {{ old('role', $user->role) === 'admin' ? 'selected' : '' }}>
                            Admin
                        </option>

                        <option value="user"
                            {{ old('role', $user->role) === 'user' ? 'selected' : '' }}>
                            User
                        </option>

                    </select>

                    @error('role')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror

                    <small class="text-muted">
                        Maksimal terdapat 3 akun dengan hak akses User.
                    </small>

                </div>

                <hr>

                {{-- UBAH PASSWORD --}}
                <div class="mb-3">

                    <label class="form-label fw-semibold">
                        Ubah Password
                    </label>

                    <small class="text-muted d-block">
                        Kosongkan password jika tidak ingin menggantinya.
                    </small>

                </div>

                {{-- PASSWORD BARU --}}
                <div class="mb-3">

                    <label for="password" class="form-label fw-semibold">
                        Password Baru
                    </label>

                    <input
                        type="password"
                        id="password"
                        name="password"
                        class="form-control @error('password') is-invalid @enderror"
                        placeholder="Masukkan password baru"
                        autocomplete="new-password">

                    @error('password')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror

                </div>

                {{-- KONFIRMASI PASSWORD --}}
                <div class="mb-3">

                    <label for="password_confirmation" class="form-label fw-semibold">
                        Konfirmasi Password Baru
                    </label>

                    <input
                        type="password"
                        id="password_confirmation"
                        name="password_confirmation"
                        class="form-control"
                        placeholder="Ulangi password baru"
                        autocomplete="new-password">

                </div>

                <hr>

                {{-- TOMBOL --}}
                <div class="d-flex gap-2">

                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save me-1"></i>
                        Simpan
                    </button>

                    <a href="{{ route('users.index') }}"
                       class="btn btn-secondary">
                        Kembali
                    </a>

                </div>

            </form>

        </div>

    </div>

</div>

@endsection
