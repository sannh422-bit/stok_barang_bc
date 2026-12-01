@extends('layouts.app')

@section('title', 'Data Barang')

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
            <h3 class="fw-bold mb-1">Data Barang</h3>
            <p class="text-muted mb-0">
                Kelola seluruh data barang Business Center.
            </p>
        </div>

        {{-- Tambah Barang Khusus Admin --}}
        @if(auth()->user()->role === 'admin')
            <a href="{{ route('barang.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-circle me-2"></i>
                Tambah Barang
            </a>
        @endif
    </div>

    {{-- Card --}}
    <div class="card border-0 shadow-sm">

        {{-- Pencarian dan Filter --}}
        <div class="card-body border-bottom">
            <form action="{{ route('barang.index') }}" method="GET">
                <div class="row g-2">

                    <div class="col-md-4">
                        <input
                            type="text"
                            name="search"
                            class="form-control"
                            placeholder="Cari kode atau nama barang..."
                            value="{{ request('search') }}">
                    </div>

                    <div class="col-md-3">
                        <select name="kategori_id" class="form-select">
                            <option value="">Semua Kategori</option>
                            @foreach($kategoris as $kategori)
                                <option
                                    value="{{ $kategori->id }}"
                                    {{ request('kategori_id') == $kategori->id ? 'selected' : '' }}>
                                    {{ $kategori->nama_kategori }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-3">
                        <select name="supplier_id" class="form-select">
                            <option value="">Semua Supplier</option>
                            @foreach($suppliers as $supplier)
                                <option
                                    value="{{ $supplier->id }}"
                                    {{ request('supplier_id') == $supplier->id ? 'selected' : '' }}>
                                    {{ $supplier->nama_supplier }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-2 d-flex gap-2">
                        <button type="submit" class="btn btn-primary flex-fill">
                            <i class="bi bi-search"></i>
                            Cari
                        </button>

                        <a href="{{ route('barang.index') }}"
                           class="btn btn-secondary"
                           title="Reset Filter">
                            <i class="bi bi-arrow-counterclockwise"></i>
                        </a>
                    </div>

                </div>
            </form>
        </div>

        {{-- Tabel Barang --}}
        <div class="card-body p-0">

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">

                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Gambar</th>
                            <th>Kode</th>
                            <th>Nama Barang</th>
                            <th>Kategori</th>
                            <th>Supplier</th>
                            <th>Stok</th>
                            <th>Harga Beli</th>
                            <th>Harga Jual</th>

                            @if(auth()->user()->role === 'admin')
                                <th width="170">Aksi</th>
                            @endif
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($barangs as $barang)
                            <tr>
                                <td>
                                    {{ $barangs->firstItem() + $loop->index }}
                                </td>

                                {{-- Gambar --}}
                                <td>
                                    @if($barang->gambar)
                                        <img
                                            src="{{ asset('storage/' . $barang->gambar) }}"
                                            alt="{{ $barang->nama_barang }}"
                                            width="55"
                                            height="55"
                                            class="rounded border"
                                            style="object-fit: cover;">
                                    @else
                                        <div
                                            class="bg-light border rounded d-flex align-items-center justify-content-center"
                                            style="width: 55px; height: 55px;">
                                            <i class="bi bi-image text-muted fs-4"></i>
                                        </div>
                                    @endif
                                </td>

                                <td>{{ $barang->kode_barang }}</td>
                                <td>{{ $barang->nama_barang }}</td>
                                <td>{{ $barang->kategori->nama_kategori ?? '-' }}</td>
                                <td>{{ $barang->supplier->nama_supplier ?? '-' }}</td>
                                <td>{{ $barang->stok }}</td>

                                <td>
                                    Rp {{ number_format($barang->harga_beli, 0, ',', '.') }}
                                </td>

                                <td>
                                    Rp {{ number_format($barang->harga_jual, 0, ',', '.') }}
                                </td>

                                {{-- Aksi Khusus Admin --}}
                                @if(auth()->user()->role === 'admin')
                                    <td>
                                        <a
                                            href="{{ route('barang.edit', $barang->id) }}"
                                            class="btn btn-warning btn-sm">
                                            <i class="bi bi-pencil-square"></i>
                                        </a>

                                        <form
                                            action="{{ route('barang.destroy', $barang->id) }}"
                                            method="POST"
                                            class="d-inline">

                                            @csrf
                                            @method('DELETE')

                                            <button
                                                type="submit"
                                                class="btn btn-danger btn-sm"
                                                onclick="return confirm('Hapus barang ini?')">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                @endif

                            </tr>
                        @empty
                            <tr>
                                <td colspan="{{ auth()->user()->role === 'admin' ? 10 : 9 }}"
                                    class="text-center py-5">
                                    Data barang tidak ditemukan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

        </div>

        {{-- Pagination --}}
        @if($barangs->total() > 0)
            <div class="card-body border-top">
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">

                    <small class="text-muted">
                        Menampilkan {{ $barangs->firstItem() }}
                        sampai {{ $barangs->lastItem() }}
                        dari {{ $barangs->total() }} data barang
                    </small>

                    @if($barangs->lastPage() > 1)
                        <nav aria-label="Navigasi halaman">
                            <ul class="pagination mb-0">

                                @foreach($barangs->getUrlRange(1, $barangs->lastPage()) as $page => $url)
                                    <li class="page-item {{ $barangs->currentPage() == $page ? 'active' : '' }}">
                                        <a
                                            class="page-link"
                                            href="{{ $url }}">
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
