@extends('layouts.app')

@section('title', 'Data Pemasukan')

@section('content')

<div class="container-fluid">

    {{-- Alert --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <i class="bi bi-check-circle me-2"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            <i class="bi bi-exclamation-circle me-2"></i>
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-1">Data Pemasukan</h3>
            <p class="text-muted mb-0">Kelola seluruh data pemasukan Bisnis Center.</p>
        </div>

        <a href="{{ route('pemasukan.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle me-1"></i>
            Tambah Pemasukan
        </a>
    </div>

    
    {{-- Total Pemasukan --}}
    <div class="row mb-4">

        <div class="col-12">

            <div class="card border-0 shadow-sm">

                <div class="card-body">

                    <div class="d-flex align-items-center">

                        <div class="rounded-circle bg-success bg-opacity-10 p-3 me-3 d-flex align-items-center justify-content-center"
                             style="width: 60px; height: 60px;">

                            <i class="bi bi-wallet2 text-success fs-4"></i>

                        </div>

                        <div>

                            <p class="text-muted mb-1">
                                Total Pemasukan
                            </p>

                            <h4 class="fw-bold text-success mb-0">
                                Rp {{ number_format($totalPemasukan, 0, ',', '.') }}
                            </h4>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>


    {{-- Filter --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">

            <form action="{{ route('pemasukan.index') }}" method="GET">
                <div class="row g-3">

                    <div class="col-md-4">
                        <label class="form-label">Cari Pemasukan</label>
                        <input
                            type="text"
                            name="search"
                            class="form-control"
                            placeholder="Cari nama pemasukan..."
                            value="{{ request('search') }}">
                    </div>

                    <div class="col-md-2">
                        <label class="form-label">Jenis Pemasukan</label>
                        <select name="jenis_pemasukan" class="form-select">
                            <option value="">Semua Jenis</option>
                            <option value="penjualan" {{ request('jenis_pemasukan') == 'penjualan' ? 'selected' : '' }}>
                                Penjualan
                            </option>
                            <option value="lainnya" {{ request('jenis_pemasukan') == 'lainnya' ? 'selected' : '' }}>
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

                    <div class="col-md-2 d-flex align-items-end gap-2">
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="bi bi-search"></i> Cari
                        </button>

                        <a href="{{ route('pemasukan.index') }}" class="btn btn-secondary">
                            <i class="bi bi-arrow-clockwise"></i>
                        </a>
                    </div>

                </div>
            </form>

        </div>
    </div>

    {{-- Tabel --}}
    <div class="card border-0 shadow-sm">
        <div class="card-body">

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Tanggal</th>
                            <th>Nama Pemasukan</th>
                            <th>Jenis</th>
                            <th>Nominal</th>
                            <th>Keterangan</th>
                            <th>Sumber</th>
                            <th width="120">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($pemasukans as $pemasukan)
                            <tr>
                                <td>
                                    {{ $pemasukans->firstItem() + $loop->index }}
                                </td>

                                <td>
                                    {{ \Carbon\Carbon::parse($pemasukan->tanggal)->format('d-m-Y') }}
                                </td>

                                <td class="fw-semibold">
                                    {{ $pemasukan->nama_pemasukan }}
                                </td>

                                <td>
                                    @if($pemasukan->jenis_pemasukan == 'penjualan')
                                        <span class="badge bg-success">Penjualan</span>
                                    @else
                                        <span class="badge bg-info">Lainnya</span>
                                    @endif
                                </td>

                                <td class="fw-semibold text-success">
                                    Rp {{ number_format($pemasukan->nominal, 0, ',', '.') }}
                                </td>

                                <td>
                                    {{ $pemasukan->keterangan ?? '-' }}
                                </td>

                                <td>
                                    @if($pemasukan->barang_keluar_id)
                                        <span class="badge bg-primary">
                                            Otomatis dari Penjualan
                                        </span>
                                    @else
                                        <span class="badge bg-secondary">
                                            Manual
                                        </span>
                                    @endif
                                </td>

                                <td>
                                    @if(!$pemasukan->barang_keluar_id)
                                        <div class="d-flex gap-1">

                                            <a
                                                href="{{ route('pemasukan.edit', $pemasukan->id) }}"
                                                class="btn btn-warning btn-sm"
                                                title="Edit">
                                                <i class="bi bi-pencil-square"></i>
                                            </a>

                                            <form
                                                action="{{ route('pemasukan.destroy', $pemasukan->id) }}"
                                                method="POST"
                                                onsubmit="return confirm('Yakin ingin menghapus pemasukan ini?')">

                                                @csrf
                                                @method('DELETE')

                                                <button type="submit" class="btn btn-danger btn-sm" title="Hapus">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>

                                        </div>
                                    @else
                                        <span class="text-muted small">Dari transaksi</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-4 text-muted">
                                    Belum ada data pemasukan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            @if($pemasukans->hasPages())
                <div class="d-flex justify-content-between align-items-center mt-3">

                    <div class="text-muted small">
                        Menampilkan {{ $pemasukans->firstItem() }}
                        sampai {{ $pemasukans->lastItem() }}
                        dari {{ $pemasukans->total() }} data
                    </div>

                    <nav>
                        <ul class="pagination pagination-sm mb-0">

                            @foreach($pemasukans->getUrlRange(1, $pemasukans->lastPage()) as $page => $url)
                                <li class="page-item {{ $pemasukans->currentPage() == $page ? 'active' : '' }}">
                                    <a class="page-link" href="{{ $url }}">
                                        {{ $page }}
                                    </a>
                                </li>
                            @endforeach

                        </ul>
                    </nav>

                </div>
            @endif

        </div>
    </div>

</div>

@endsection
