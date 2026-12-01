@extends('layouts.app')

@section('title', 'Kelola Pengguna')

@section('content')

<div class="container-fluid">

    {{-- HEADER --}}
    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>
            <h2 class="mb-1">Kelola Pengguna</h2>

            <p class="text-muted mb-0">
                Kelola akun pengguna dan hak akses sistem.
            </p>
        </div>

        @if($jumlahUser < 3)
            <a href="{{ route('users.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-circle me-1"></i>
                Tambah Pengguna
            </a>
        @endif

    </div>

    {{-- PESAN SUKSES --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">

            <i class="bi bi-check-circle me-2"></i>
            {{ session('success') }}

            <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert">
            </button>

        </div>
    @endif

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

    {{-- INFORMASI JUMLAH USER --}}
    <div class="alert {{ $jumlahUser >= 3 ? 'alert-warning' : 'alert-info' }} mb-4">
        <i class="bi bi-people me-2"></i>

        Jumlah akun User:
        <strong>{{ $jumlahUser }} dari 3 akun</strong>

        @if($jumlahUser >= 3)
            <span class="ms-1">
                — Batas maksimal akun User sudah tercapai.
            </span>
        @else
            <span class="ms-1">
                — Masih tersedia {{ 3 - $jumlahUser }} slot akun User.
            </span>
        @endif
    </div>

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

    {{-- DATA PENGGUNA --}}
    <div class="card border-0 shadow-sm">

        <div class="card-header bg-white py-3">

            <h5 class="mb-0 fw-bold">
                <i class="bi bi-people me-2"></i>
                Data Pengguna
            </h5>

        </div>

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-bordered table-hover align-middle mb-0">

                    <thead class="table-light">

                        <tr>
                            <th width="5%" class="text-center">No</th>
                            <th>Nama</th>
                            <th>Email</th>
                            <th width="15%" class="text-center">Role</th>
                            <th width="20%" class="text-center">Aksi</th>
                        </tr>

                    </thead>

                    <tbody>

                        @forelse($users as $user)

                            <tr>

                                {{-- NOMOR --}}
                                <td class="text-center">
                                    {{ $loop->iteration }}
                                </td>

                                {{-- NAMA --}}
                                <td class="fw-semibold">

                                    {{ $user->name }}

                                    @if($user->id === auth()->id())
                                        <span class="badge bg-secondary ms-1">
                                            Akun Anda
                                        </span>
                                    @endif

                                </td>

                                {{-- EMAIL --}}
                                <td>
                                    {{ $user->email }}
                                </td>

                                {{-- ROLE --}}
                                <td class="text-center">

                                    @if($user->role === 'admin')

                                        <span class="badge bg-primary">
                                            <i class="bi bi-shield-check me-1"></i>
                                            Admin
                                        </span>

                                    @else

                                        <span class="badge bg-secondary">
                                            <i class="bi bi-person me-1"></i>
                                            User
                                        </span>

                                    @endif

                                </td>

                                {{-- AKSI --}}
                                <td class="text-center">

                                    @if($user->role === 'admin')

                                        <span class="text-muted small">
                                            <i class="bi bi-lock-fill me-1"></i>
                                            Dilindungi
                                        </span>

                                    @elseif($user->id === auth()->id())

                                        <span class="text-muted small">
                                            <i class="bi bi-lock-fill me-1"></i>
                                            Akun sendiri
                                        </span>

                                    @else

                                        <a href="{{ route('users.edit', $user) }}"
                                           class="btn btn-sm btn-warning"
                                           title="Edit Pengguna">

                                            <i class="bi bi-pencil-square"></i>
                                            Edit

                                        </a>

                                        <form action="{{ route('users.destroy', $user) }}"
                                              method="POST"
                                              class="d-inline"
                                              onsubmit="return confirm('Yakin ingin menghapus pengguna ini?');">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="btn btn-sm btn-danger"
                                                    title="Hapus Pengguna">

                                                <i class="bi bi-trash"></i>
                                                Hapus

                                            </button>

                                        </form>

                                    @endif

                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="5" class="text-center text-muted py-4">
                                    <i class="bi bi-inbox fs-3 d-block mb-2"></i>
                                    Belum ada data pengguna.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

        <div class="card-footer bg-white text-muted small">
            Total pengguna: {{ $users->count() }} akun
        </div>

    </div>

</div>

@endsection
