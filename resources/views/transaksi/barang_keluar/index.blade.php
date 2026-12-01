
@extends('layouts.app')

@section('title', 'Barang Keluar')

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
            <h3 class="fw-bold">Data Barang Keluar</h3>
            <p class="text-muted mb-0">
                Kelola transaksi barang keluar Business Center.
            </p>
        </div>

        <a href="{{ route('barang-keluar.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle me-2"></i>
            Tambah Barang Keluar
        </a>
    </div>

    {{-- Card --}}
    <div class="card border-0 shadow-sm">

        {{-- Pencarian dan Filter --}}
        <div class="card-body border-bottom">

            <form action="{{ route('barang-keluar.index') }}" method="GET">

                <div class="row g-2 align-items-end">

                    <div class="col-md-3">
                        <label class="form-label">Cari Barang</label>
                        <input
                            type="text"
                            name="search"
                            class="form-control"
                            placeholder="Cari nama barang..."
                            value="{{ request('search') }}">
                    </div>

                    <div class="col-md-2">
                        <label class="form-label">Jenis Transaksi</label>
                        <select name="jenis_transaksi" class="form-select">
                            <option value="">Semua Jenis</option>
                            <option value="penjualan" {{ request('jenis_transaksi') == 'penjualan' ? 'selected' : '' }}>
                                Penjualan
                            </option>
                            <option value="internal" {{ request('jenis_transaksi') == 'internal' ? 'selected' : '' }}>
                                Pemakaian Internal
                            </option>
                            <option value="lainnya" {{ request('jenis_transaksi') == 'lainnya' ? 'selected' : '' }}>
                                Lainnya
                            </option>
                        </select>
                    </div>

                    <div class="col-md-2">
                        <label class="form-label">Tanggal Mulai</label>
                        <input
                            type="date"
                            name="tanggal_mulai"
                            class="form-control"
                            value="{{ request('tanggal_mulai') }}">
                    </div>

                    <div class="col-md-2">
                        <label class="form-label">Tanggal Akhir</label>
                        <input
                            type="date"
                            name="tanggal_akhir"
                            class="form-control"
                            value="{{ request('tanggal_akhir') }}">
                    </div>

                    <div class="col-md-3 d-flex gap-2">
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="bi bi-search"></i>
                            Cari
                        </button>

                        <a href="{{ route('barang-keluar.index') }}"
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
                            <th>Jenis Transaksi</th>
                            <th>Tanggal</th>
                            <th>Keterangan</th>
                            <th width="170">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                    @forelse($barangKeluars as $keluar)

                        <tr>
                            <td>
                                {{ $barangKeluars->firstItem() + $loop->index }}
                            </td>

                            <td>
                                {{ $keluar->barang->nama_barang ?? '-' }}
                            </td>

                            <td>{{ $keluar->jumlah }}</td>

                            <td>
                                @if($keluar->jenis_transaksi == 'penjualan')
                                    <span class="badge bg-success">Penjualan</span>
                                @elseif($keluar->jenis_transaksi == 'internal')
                                    <span class="badge bg-info text-dark">Pemakaian Internal</span>
                                @else
                                    <span class="badge bg-secondary">Lainnya</span>
                                @endif
                            </td>

                            <td>
                                {{ \Carbon\Carbon::parse($keluar->tanggal)->format('d-m-Y') }}
                            </td>

                            <td>{{ $keluar->keterangan ?? '-' }}</td>

                            <td>
                                <a href="{{ route('barang-keluar.edit', $keluar->id) }}"
                                   class="btn btn-warning btn-sm">
                                    <i class="bi bi-pencil-square"></i>
                                </a>

                                <form
                                    action="{{ route('barang-keluar.destroy', $keluar->id) }}"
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
                            <td colspan="7" class="text-center py-5">
                                Data barang keluar tidak ditemukan.
                            </td>
                        </tr>

                    @endforelse

                    </tbody>

                </table>

            </div>

        </div>

        {{-- Informasi dan Pagination --}}
        @if($barangKeluars->total() > 0)
            <div class="card-body border-top">

                <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">

                    <small class="text-muted">
                        Menampilkan
                        {{ $barangKeluars->firstItem() }}
                        sampai
                        {{ $barangKeluars->lastItem() }}
                        dari
                        {{ $barangKeluars->total() }}
                        data barang keluar
                    </small>

                    @if($barangKeluars->lastPage() > 1)
                        <nav aria-label="Navigasi halaman">
                            <ul class="pagination mb-0">

                                @foreach($barangKeluars->getUrlRange(1, $barangKeluars->lastPage()) as $page => $url)

                                    <li class="page-item {{ $barangKeluars->currentPage() == $page ? 'active' : '' }}">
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
