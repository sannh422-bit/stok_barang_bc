
@extends('layouts.app')

@section('title', 'Data Pengeluaran')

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
            <h3 class="fw-bold mb-1">Data Pengeluaran</h3>
            <p class="text-muted mb-0">
                Kelola seluruh pencatatan pengeluaran Business Center.
            </p>
        </div>

        <a href="{{ route('pengeluaran.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle me-2"></i>
            Tambah Pengeluaran
        </a>

    </div>

   
    {{-- Ringkasan --}}
    <div class="row mb-4">

        <div class="col-12">

            <div class="card border-0 shadow-sm">

                <div class="card-body">

                    <div class="d-flex align-items-center">

                        <div class="bg-danger bg-opacity-10 rounded-circle p-3 me-3 d-flex align-items-center justify-content-center"
                             style="width: 60px; height: 60px;">

                            <i class="bi bi-wallet2 text-danger fs-4"></i>

                        </div>

                        <div>

                            <p class="text-muted mb-1">
                                Total Pengeluaran
                            </p>

                            <h4 class="fw-bold text-danger mb-0">
                                Rp {{ number_format($totalPengeluaran, 0, ',', '.') }}
                            </h4>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>


    {{-- Tabel --}}
    <div class="card border-0 shadow-sm">

        {{-- Pencarian dan Filter --}}
        <div class="card-body border-bottom">

            <form action="{{ route('pengeluaran.index') }}" method="GET">

                <div class="row g-2">

                    <div class="col-md-3">
                        <input
                            type="text"
                            name="search"
                            class="form-control"
                            placeholder="Cari pengeluaran..."
                            value="{{ request('search') }}">
                    </div>

                    <div class="col-md-2">
                        <select name="jenis_pengeluaran" class="form-select">
                            <option value="">Semua Jenis</option>
                            <option value="pembelian_barang" {{ request('jenis_pengeluaran') == 'pembelian_barang' ? 'selected' : '' }}>
                                Pembelian Barang
                            </option>
                            <option value="operasional" {{ request('jenis_pengeluaran') == 'operasional' ? 'selected' : '' }}>
                                Operasional
                            </option>
                            <option value="lainnya" {{ request('jenis_pengeluaran') == 'lainnya' ? 'selected' : '' }}>
                                Lainnya
                            </option>
                        </select>
                    </div>

                    <div class="col-md-2">
                        <input
                            type="date"
                            name="tanggal_mulai"
                            class="form-control"
                            value="{{ request('tanggal_mulai') }}">
                    </div>

                    <div class="col-md-2">
                        <input
                            type="date"
                            name="tanggal_akhir"
                            class="form-control"
                            value="{{ request('tanggal_akhir') }}">
                    </div>

                    <div class="col-md-1">
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="bi bi-search"></i>
                        </button>
                    </div>

                    <div class="col-md-2">
                        <a href="{{ route('pengeluaran.index') }}"
                           class="btn btn-secondary w-100">
                            <i class="bi bi-arrow-counterclockwise me-1"></i>
                            Reset
                        </a>
                    </div>

                </div>

            </form>

        </div>

        {{-- Isi Tabel --}}
        <div class="card-body p-0">

            <div class="table-responsive">

                <table class="table table-hover align-middle mb-0">

                    <thead class="table-light">
                        <tr>
                            <th width="70">No</th>
                            <th>Tanggal</th>
                            <th>Nama Pengeluaran</th>
                            <th>Jenis</th>
                            <th>Nominal</th>
                            <th>Keterangan</th>
                            <th width="150">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($pengeluarans as $pengeluaran)

                            <tr>

                                <td>
                                    {{ $pengeluarans->firstItem() + $loop->index }}
                                </td>

                                <td>
                                    {{ $pengeluaran->tanggal->format('d-m-Y') }}
                                </td>

                                <td>
                                    {{ $pengeluaran->nama_pengeluaran }}
                                </td>

                                <td>
                                    @if($pengeluaran->jenis_pengeluaran == 'pembelian_barang')
                                        <span class="badge bg-primary">Pembelian Barang</span>
                                    @elseif($pengeluaran->jenis_pengeluaran == 'operasional')
                                        <span class="badge bg-warning text-dark">Operasional</span>
                                    @else
                                        <span class="badge bg-secondary">Lainnya</span>
                                    @endif
                                </td>

                                <td class="fw-semibold text-danger">
                                    Rp{{ number_format($pengeluaran->nominal, 0, ',', '.') }}
                                </td>

                                <td>
                                    {{ $pengeluaran->keterangan ?? '-' }}
                                </td>

                                <td>

                                    @if($pengeluaran->barang_masuk_id === null)

                                        <a
                                            href="{{ route('pengeluaran.edit', $pengeluaran->id) }}"
                                            class="btn btn-warning btn-sm">
                                            <i class="bi bi-pencil-square"></i>
                                        </a>

                                        <form
                                            action="{{ route('pengeluaran.destroy', $pengeluaran->id) }}"
                                            method="POST"
                                            class="d-inline">

                                            @csrf
                                            @method('DELETE')

                                            <button
                                                type="submit"
                                                class="btn btn-danger btn-sm"
                                                onclick="return confirm('Yakin ingin menghapus pengeluaran ini?')">
                                                <i class="bi bi-trash"></i>
                                            </button>

                                        </form>

                                    @else

                                        <span class="text-muted small">
                                            Otomatis dari Barang Masuk
                                        </span>

                                    @endif

                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="7" class="text-center py-5">
                                    Data pengeluaran belum tersedia.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

        {{-- Pagination --}}
        @if($pengeluarans->total() > 0)

            <div class="card-body border-top">

                <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">

                    <small class="text-muted">
                        Menampilkan {{ $pengeluarans->firstItem() }}
                        sampai {{ $pengeluarans->lastItem() }}
                        dari {{ $pengeluarans->total() }} data pengeluaran
                    </small>

                    @if($pengeluarans->lastPage() > 1)

                        <nav aria-label="Navigasi halaman">
                            <ul class="pagination mb-0">

                                @foreach($pengeluarans->getUrlRange(1, $pengeluarans->lastPage()) as $page => $url)

                                    <li class="page-item {{ $pengeluarans->currentPage() == $page ? 'active' : '' }}">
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
