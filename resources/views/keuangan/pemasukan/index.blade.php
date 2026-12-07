@extends('layouts.app')

@section('title', 'Data Pemasukan')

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
            <h3 class="fw-bold mb-1">Data Pemasukan</h3>
            <p class="text-muted mb-0">
                Kelola seluruh pencatatan pemasukan Business Center.
            </p>
        </div>

        <a href="{{ route('pemasukan.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle me-2"></i>
            Tambah Pemasukan
        </a>

    </div>

    {{-- Ringkasan --}}
    <div class="row mb-4">

        <div class="col-12">

            <div class="card border-0 shadow-sm">

                <div class="card-body">

                    <div class="d-flex align-items-center">

                        <div class="bg-success bg-opacity-10 rounded-circle p-3 me-3 d-flex align-items-center justify-content-center"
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

    {{-- Tabel --}}
    <div class="card border-0 shadow-sm">

        {{-- Pencarian dan Filter --}}
        <div class="card-body border-bottom">

            <form action="{{ route('pemasukan.index') }}" method="GET">

                <div class="row g-2">

                    <div class="col-md-3">
                        <input
                            type="text"
                            name="search"
                            class="form-control"
                            placeholder="Cari pemasukan..."
                            value="{{ request('search') }}">
                    </div>

                    <div class="col-md-2">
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
                        <a href="{{ route('pemasukan.index') }}"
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
                            <th>Nama Pemasukan</th>
                            <th>Jenis</th>
                            <th>Nominal</th>
                            <th>Keterangan</th>
                            <th>Sumber</th>
                            <th width="150">Aksi</th>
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

                                <td>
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
                                    Rp{{ number_format($pemasukan->nominal, 0, ',', '.') }}
                                </td>

                                <td>
                                    {{ $pemasukan->keterangan ?? '-' }}
                                </td>

                                <td>
                                    @if($pemasukan->barang_keluar_id)
                                        <span class="text-muted small">
                                            Otomatis dari Penjualan
                                        </span>
                                    @else
                                        <span class="badge bg-secondary">
                                            Manual
                                        </span>
                                    @endif
                                </td>

                                <td>

                                    @if($pemasukan->barang_keluar_id === null)

                                        <a
                                            href="{{ route('pemasukan.edit', $pemasukan->id) }}"
                                            class="btn btn-warning btn-sm">
                                            <i class="bi bi-pencil-square"></i>
                                        </a>

                                        <form
                                            action="{{ route('pemasukan.destroy', $pemasukan->id) }}"
                                            method="POST"
                                            class="d-inline">

                                            @csrf
                                            @method('DELETE')

                                            <button
                                                type="submit"
                                                class="btn btn-danger btn-sm"
                                                onclick="return confirm('Yakin ingin menghapus pemasukan ini?')">
                                                <i class="bi bi-trash"></i>
                                            </button>

                                        </form>

                                    @else

                                        <span class="text-muted small">
                                            Dari transaksi
                                        </span>

                                    @endif

                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="8" class="text-center py-5">
                                    Data pemasukan belum tersedia.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

        {{-- Pagination --}}
        @if($pemasukans->total() > 0)

            <div class="card-body border-top">

                <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">

                    <small class="text-muted">
                        Menampilkan {{ $pemasukans->firstItem() }}
                        sampai {{ $pemasukans->lastItem() }}
                        dari {{ $pemasukans->total() }} data pemasukan
                    </small>

                    @if($pemasukans->lastPage() > 1)

                        <nav aria-label="Navigasi halaman">
                            <ul class="pagination mb-0">

                                @foreach($pemasukans->getUrlRange(1, $pemasukans->lastPage()) as $page => $url)

                                    <li class="page-item {{ $pemasukans->currentPage() == $page ? 'active' : '' }}">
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
