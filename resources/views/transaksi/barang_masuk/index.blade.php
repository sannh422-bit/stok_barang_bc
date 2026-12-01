
@extends('layouts.app')

@section('title', 'Barang Masuk')

@section('content')

<div class="container-fluid">

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <i class="bi bi-check-circle me-2"></i>
            {{ session('success') }}
            <button class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold">Data Barang Masuk</h3>
            <p class="text-muted mb-0">
                Kelola transaksi barang masuk Business Center.
            </p>
        </div>

        <a href="{{ route('barang-masuk.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle me-2"></i>
            Tambah Barang Masuk
        </a>
    </div>

    {{-- Card --}}
    <div class="card border-0 shadow-sm">

        {{-- Pencarian dan Filter --}}
        <div class="card-body border-bottom">

            <form action="{{ route('barang-masuk.index') }}" method="GET">

                <div class="row g-2 align-items-end">

                    <div class="col-md-4">
                        <label class="form-label">Cari Barang</label>
                        <input
                            type="text"
                            name="search"
                            class="form-control"
                            placeholder="Cari nama barang..."
                            value="{{ request('search') }}">
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Tanggal Mulai</label>
                        <input
                            type="date"
                            name="tanggal_mulai"
                            class="form-control"
                            value="{{ request('tanggal_mulai') }}">
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Tanggal Akhir</label>
                        <input
                            type="date"
                            name="tanggal_akhir"
                            class="form-control"
                            value="{{ request('tanggal_akhir') }}">
                    </div>

                    <div class="col-md-2 d-flex gap-2">
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="bi bi-search"></i>
                            Cari
                        </button>

                        <a href="{{ route('barang-masuk.index') }}"
                           class="btn btn-secondary"
                           title="Reset filter">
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
                            <th width="60">No</th>
                            <th>Barang</th>
                            <th>Jumlah</th>
                            <th>Tanggal</th>
                            <th>Keterangan</th>
                            <th width="170">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                    @forelse($barangMasuks as $masuk)

                        <tr>
                            <td>
                                {{ $barangMasuks->firstItem() + $loop->index }}
                            </td>

                            <td>
                                {{ $masuk->barang->nama_barang ?? '-' }}
                            </td>

                            <td>{{ $masuk->jumlah }}</td>

                            <td>
                                {{ \Carbon\Carbon::parse($masuk->tanggal)->format('d-m-Y') }}
                            </td>

                            <td>{{ $masuk->keterangan ?? '-' }}</td>

                            <td>
                                <a href="{{ route('barang-masuk.edit', $masuk->id) }}"
                                   class="btn btn-warning btn-sm">
                                    <i class="bi bi-pencil-square"></i>
                                </a>

                                <form
                                    action="{{ route('barang-masuk.destroy', $masuk->id) }}"
                                    method="POST"
                                    class="d-inline">

                                    @csrf
                                    @method('DELETE')

                                    <button
                                        class="btn btn-danger btn-sm"
                                        onclick="return confirm('Hapus data ini?')">
                                        <i class="bi bi-trash"></i>
                                    </button>

                                </form>
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="6" class="text-center py-5">
                                Data barang masuk tidak ditemukan.
                            </td>
                        </tr>

                    @endforelse

                    </tbody>

                </table>

            </div>

        </div>

        {{-- Informasi dan Pagination --}}
        @if($barangMasuks->total() > 0)
            <div class="card-body border-top">

                <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">

                    <small class="text-muted">
                        Menampilkan
                        {{ $barangMasuks->firstItem() }}
                        sampai
                        {{ $barangMasuks->lastItem() }}
                        dari
                        {{ $barangMasuks->total() }}
                        data barang masuk
                    </small>

                    @if($barangMasuks->lastPage() > 1)
                        <nav aria-label="Navigasi halaman">
                            <ul class="pagination mb-0">

                                @foreach($barangMasuks->getUrlRange(1, $barangMasuks->lastPage()) as $page => $url)

                                    <li class="page-item {{ $barangMasuks->currentPage() == $page ? 'active' : '' }}">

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
