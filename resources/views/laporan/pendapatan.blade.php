
@extends('layouts.app')

@section('title', 'Laporan Pendapatan')

@section('content')

<div class="container-fluid">

    {{-- HEADER WEBSITE --}}
    <div class="d-flex justify-content-between align-items-center mb-4 no-print">

        <div>
            <h2 class="fw-bold mb-1">
                Laporan Pendapatan
            </h2>

            <p class="text-muted mb-0">
                Rekap pendapatan berdasarkan transaksi barang keluar.
            </p>
        </div>

        <div class="d-flex gap-2">

            <a href="{{ route('laporan.stok') }}"
               class="btn btn-secondary">
                <i class="bi bi-arrow-left me-1"></i>
                Kembali ke Laporan
            </a>

            <button onclick="window.print()"
                    class="btn btn-primary">
                <i class="bi bi-printer me-1"></i>
                Cetak Laporan
            </button>

        </div>
    </div>


    {{-- HEADER KHUSUS PRINT --}}
    <div class="print-header d-none">

        <h3>BUSINESS CENTER</h3>
        <h5>SMKN 5 KABUPATEN TANGERANG</h5>
        <h4>LAPORAN PENDAPATAN</h4>

        <p>
            Rekap pendapatan berdasarkan transaksi barang keluar.
        </p>

        <small>
            Periode:

            {{ request('tanggal_mulai')
                ? \Carbon\Carbon::parse(request('tanggal_mulai'))->format('d-m-Y')
                : 'Semua' }}

            s/d

            {{ request('tanggal_akhir')
                ? \Carbon\Carbon::parse(request('tanggal_akhir'))->format('d-m-Y')
                : 'Semua' }}

            <br>

            Dicetak pada {{ now()->format('d-m-Y H:i') }}
        </small>

    </div>


    {{-- RINGKASAN --}}
    <div class="row g-3 mb-4 report-summary">

        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <small class="text-muted">
                        Total Transaksi
                    </small>

                    <h3 class="fw-bold mt-2 mb-0">
                        {{ $totalTransaksi }}
                    </h3>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <small class="text-muted">
                        Total Barang Terjual
                    </small>

                    <h3 class="fw-bold mt-2 mb-0">
                        {{ $totalJumlah }}
                    </h3>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <small class="text-muted">
                        Total Pendapatan
                    </small>

                    <h3 class="fw-bold text-success mt-2 mb-0">
                        Rp {{ number_format($totalPendapatan, 0, ',', '.') }}
                    </h3>
                </div>
            </div>
        </div>

    </div>


    {{-- FILTER DAN PENCARIAN --}}
    <div class="card border-0 shadow-sm mb-4 no-print">

        <div class="card-header bg-white">
            <h5 class="fw-bold mb-0">
                <i class="bi bi-funnel text-primary me-2"></i>
                Filter Laporan
            </h5>
        </div>

        <div class="card-body">

            <form method="GET"
                  action="{{ route('laporan.pendapatan') }}">

                <div class="row g-3 align-items-end">

                    {{-- PENCARIAN --}}
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">
                            Cari Nama Barang
                        </label>

                        <input
                            type="text"
                            name="search"
                            class="form-control"
                            placeholder="Masukkan nama barang..."
                            value="{{ request('search') }}"
                        >
                    </div>

                    {{-- TANGGAL MULAI --}}
                    <div class="col-md-3">
                        <label class="form-label fw-semibold">
                            Tanggal Mulai
                        </label>

                        <input
                            type="date"
                            name="tanggal_mulai"
                            class="form-control"
                            value="{{ request('tanggal_mulai') }}"
                        >
                    </div>

                    {{-- TANGGAL AKHIR --}}
                    <div class="col-md-3">
                        <label class="form-label fw-semibold">
                            Tanggal Akhir
                        </label>

                        <input
                            type="date"
                            name="tanggal_akhir"
                            class="form-control"
                            value="{{ request('tanggal_akhir') }}"
                        >
                    </div>

                    {{-- BUTTON --}}
                    <div class="col-md-2">
                        <div class="d-flex gap-2">

                            <button type="submit"
                                    class="btn btn-primary flex-grow-1">
                                <i class="bi bi-search me-1"></i>
                                Filter
                            </button>

                            <a href="{{ route('laporan.pendapatan') }}"
                               class="btn btn-light border"
                               title="Reset Filter">
                                <i class="bi bi-arrow-clockwise"></i>
                            </a>

                        </div>
                    </div>

                </div>

            </form>

        </div>
    </div>


    {{-- INFORMASI FILTER --}}
    @if(request()->filled('search') || request()->filled('tanggal_mulai') || request()->filled('tanggal_akhir'))

        <div class="alert alert-light border mb-4 no-print">

            <i class="bi bi-info-circle me-2"></i>

            Menampilkan data pendapatan berdasarkan pencarian
            atau periode tanggal yang dipilih.

        </div>

    @endif


    {{-- DATA PENDAPATAN --}}
    <div class="card border-0 shadow-sm">

        <div class="card-header bg-white">
            <h5 class="fw-bold mb-0">
                <i class="bi bi-cash-stack text-success me-2"></i>
                Data Pendapatan
            </h5>
        </div>

        <div class="card-body p-0">

            <div class="table-responsive">

                <table class="table table-hover align-middle mb-0">

                    <thead class="table-light">
                        <tr>
                            <th width="60">No</th>
                            <th>Tanggal</th>
                            <th>Kode Barang</th>
                            <th>Nama Barang</th>
                            <th class="text-center">Jumlah</th>
                            <th class="text-end">Harga Jual</th>
                            <th class="text-end">Pendapatan</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($barangKeluar as $item)

                            @php
                                $hargaJual = $item->barang->harga_jual ?? 0;
                                $pendapatan = $item->jumlah * $hargaJual;
                            @endphp

                            <tr>

                                <td>
                                    {{ $barangKeluar->firstItem() + $loop->index }}
                                </td>

                                <td>
                                    {{ \Carbon\Carbon::parse($item->tanggal)->format('d-m-Y') }}
                                </td>

                                <td>
                                    <strong>
                                        {{ $item->barang->kode_barang ?? '-' }}
                                    </strong>
                                </td>

                                <td>
                                    {{ $item->barang->nama_barang ?? '-' }}
                                </td>

                                <td class="text-center">
                                    {{ $item->jumlah }}
                                </td>

                                <td class="text-end">
                                    Rp {{ number_format($hargaJual, 0, ',', '.') }}
                                </td>

                                <td class="text-end">
                                    <strong>
                                        Rp {{ number_format($pendapatan, 0, ',', '.') }}
                                    </strong>
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="7" class="text-center py-5">

                                    <i class="bi bi-inbox display-5 text-muted"></i>

                                    <br><br>

                                    <strong>
                                        Belum ada data pendapatan.
                                    </strong>

                                    <br>

                                    <small class="text-muted">
                                        Coba ubah pencarian atau periode tanggal.
                                    </small>

                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                    @if($barangKeluar->count() > 0)

                        <tfoot>
                            <tr>

                                <th colspan="4" class="text-end">
                                    TOTAL
                                </th>

                                <th class="text-center">
                                    {{ $totalJumlah }}
                                </th>

                                <th></th>

                                <th class="text-end">
                                    Rp {{ number_format($totalPendapatan, 0, ',', '.') }}
                                </th>

                            </tr>
                        </tfoot>

                    @endif

                </table>

            </div>
        </div>


        {{-- JUMLAH DATA DAN PAGINATION --}}
        @if($barangKeluar->total() > 0)

            <div class="card-footer bg-white d-flex justify-content-between align-items-center flex-wrap gap-3 no-print">

                <small class="text-muted">
                    Menampilkan
                    {{ $barangKeluar->firstItem() }}
                    sampai
                    {{ $barangKeluar->lastItem() }}
                    dari
                    {{ $barangKeluar->total() }}
                    data pendapatan
                </small>

                @if($barangKeluar->lastPage() > 1)

                    <nav aria-label="Navigasi halaman">

                        <ul class="pagination mb-0">

                            @foreach($barangKeluar->getUrlRange(1, $barangKeluar->lastPage()) as $page => $url)

                                <li class="page-item {{ $barangKeluar->currentPage() == $page ? 'active' : '' }}">

                                    <a class="page-link" href="{{ $url }}">
                                        {{ $page }}
                                    </a>

                                </li>

                            @endforeach

                        </ul>

                    </nav>

                @endif

            </div>

        @endif

    </div>

</div>

@endsection
