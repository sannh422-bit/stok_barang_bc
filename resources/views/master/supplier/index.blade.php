@extends('layouts.app')

@section('title', 'Data Supplier')

@section('content')

<div class="container-fluid">

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <i class="bi bi-check-circle me-2"></i>
            {{ session('success') }}
            <button class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            <i class="bi bi-exclamation-circle me-2"></i>
            {{ session('error') }}
            <button class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>
            <h3 class="fw-bold mb-1">
                Data Supplier
            </h3>

            <p class="text-muted mb-0">
                Kelola seluruh data supplier Business Center.
            </p>
        </div>

        @if(auth()->user()->role === 'admin')
            <a href="{{ route('supplier.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-circle me-2"></i>
                Tambah Supplier
            </a>
        @endif

    </div>

    {{-- Card --}}
    <div class="card border-0 shadow-sm">

        {{-- Pencarian --}}
        <div class="card-body border-bottom">
            <form action="{{ route('supplier.index') }}" method="GET">
                <div class="row g-2">

                    <div class="col-md-10">
                        <input
                            type="text"
                            name="search"
                            class="form-control"
                            placeholder="Cari nama supplier..."
                            value="{{ request('search') }}">
                    </div>

                    <div class="col-md-2 d-flex gap-2">
                        <button type="submit" class="btn btn-primary flex-fill">
                            <i class="bi bi-search"></i>
                            Cari
                        </button>

                        <a href="{{ route('supplier.index') }}"
                           class="btn btn-secondary"
                           title="Reset Filter">
                            <i class="bi bi-arrow-counterclockwise"></i>
                        </a>
                    </div>

                </div>
            </form>
        </div>

        {{-- Tabel --}}
        <div class="card-body p-0">

            <div class="table-responsive">

                <table class="table table-hover align-middle mb-0">

                    <thead class="table-light">
                        <tr>
                            <th width="80">No</th>
                            <th>Nama Supplier</th>
                            <th>No. HP</th>
                            <th>Alamat</th>

                            @if(auth()->user()->role === 'admin')
                                <th width="180">Aksi</th>
                            @endif
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($suppliers as $supplier)

                            <tr>

                                <td>
                                    {{ $suppliers->firstItem() + $loop->index }}
                                </td>

                                <td>
                                    {{ $supplier->nama_supplier }}
                                </td>

                                <td>
                                    {{ $supplier->no_hp ?? '-' }}
                                </td>

                                <td>
                                    {{ $supplier->alamat ?? '-' }}
                                </td>

                                @if(auth()->user()->role === 'admin')
                                    <td>

                                        <a
                                            href="{{ route('supplier.edit', $supplier->id) }}"
                                            class="btn btn-warning btn-sm">
                                            <i class="bi bi-pencil-square"></i>
                                        </a>

                                        <form
                                            action="{{ route('supplier.destroy', $supplier->id) }}"
                                            method="POST"
                                            class="d-inline">

                                            @csrf
                                            @method('DELETE')

                                            <button
                                                type="submit"
                                                class="btn btn-danger btn-sm"
                                                onclick="return confirm('Hapus supplier ini?')">
                                                <i class="bi bi-trash"></i>
                                            </button>

                                        </form>

                                    </td>
                                @endif

                            </tr>

                        @empty

                            <tr>
                                <td colspan="{{ auth()->user()->role === 'admin' ? 5 : 4 }}"
                                    class="text-center py-5">
                                    Data supplier tidak ditemukan.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

        {{-- Pagination --}}
        @if($suppliers->total() > 0)

            <div class="card-body border-top">

                <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">

                    <small class="text-muted">
                        Menampilkan {{ $suppliers->firstItem() }}
                        sampai {{ $suppliers->lastItem() }}
                        dari {{ $suppliers->total() }} data supplier
                    </small>

                    @if($suppliers->lastPage() > 1)

                        <nav aria-label="Navigasi halaman">
                            <ul class="pagination mb-0">

                                @foreach($suppliers->getUrlRange(1, $suppliers->lastPage()) as $page => $url)

                                    <li class="page-item {{ $suppliers->currentPage() == $page ? 'active' : '' }}">
                                        <a class="page-link" href="{{ $url }}">
                                            {{ $page }}
                                        </a>
                                    </li>

                                @endforeach

                            </ul>
                        </nav>

                    @endif

                </div>

            </div>

        @endif

    </div>

</div>

@endsection
