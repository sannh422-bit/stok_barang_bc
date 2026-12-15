<aside class="sidebar">

    <!-- Logo -->
    <div class="sidebar-header text-center py-4">

        <img src="{{ asset('images/logo-smkn5.png') }}"
             alt="Logo SMKN 5 Kabupaten Tangerang"
             class="img-fluid mb-2"
             style="width: 200px; height: 160px; object-fit: contain;">

        <h4 class="text-white fw-bold mb-1">
            Business Center
        </h4>

        <small class="text-white-50">
            SMKN 5 Kabupaten Tangerang
        </small>
    </div>

    <!-- Menu -->
    <ul class="nav flex-column px-3 mt-3">

        <!-- Dashboard -->
        <li class="nav-item mb-2">
            <a href="{{ route('dashboard') }}"
               class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i class="bi bi-speedometer2 me-2"></i>
                Dashboard
            </a>
        </li>

        <!-- MASTER DATA -->
        <li class="mt-3 mb-2 text-white-50 small fw-bold">
            MASTER DATA
        </li>

        <li class="nav-item">
            <a href="{{ route('barang.index') }}"
               class="nav-link {{ request()->routeIs('barang.*') ? 'active' : '' }}">
                <i class="bi bi-box-seam me-2"></i>
                Barang
            </a>
        </li>

        <li class="nav-item">
            <a href="{{ route('kategori.index') }}"
               class="nav-link {{ request()->routeIs('kategori.*') ? 'active' : '' }}">
                <i class="bi bi-tags me-2"></i>
                Kategori
            </a>
        </li>

        <li class="nav-item">
            <a href="{{ route('supplier.index') }}"
               class="nav-link {{ request()->routeIs('supplier.*') ? 'active' : '' }}">
                <i class="bi bi-truck me-2"></i>
                Supplier
            </a>
        </li>

        <!-- TRANSAKSI -->
        <li class="mt-3 mb-2 text-white-50 small fw-bold">
            TRANSAKSI
        </li>

        <li class="nav-item">
            <a href="{{ route('barang-masuk.index') }}"
               class="nav-link {{ request()->routeIs('barang-masuk.*') ? 'active' : '' }}">
                <i class="bi bi-box-arrow-in-down me-2"></i>
                Barang Masuk
            </a>
        </li>

        <li class="nav-item">
            <a href="{{ route('barang-keluar.index') }}"
               class="nav-link {{ request()->routeIs('barang-keluar.*') ? 'active' : '' }}">
                <i class="bi bi-box-arrow-up me-2"></i>
                Barang Keluar
            </a>
        </li>

        <li class="nav-item">
            <a href="{{ route('barang-rusak.index') }}"
               class="nav-link {{ request()->routeIs('barang-rusak.*') ? 'active' : '' }}">
                <i class="bi bi-exclamation-triangle me-2"></i>
                Barang Rusak
            </a>
        </li>

        @if(auth()->user()->role === 'admin')

            <!-- KEUANGAN -->
            <li class="mt-3 mb-2 text-white-50 small fw-bold">
                KEUANGAN
            </li>

            <li class="nav-item">
                <a href="{{ route('modal.index') }}"
                   class="nav-link {{ request()->routeIs('modal.*') ? 'active' : '' }}">
                    <i class="bi bi-wallet2 me-2"></i>
                    Modal
                </a>
            </li>

            <li class="nav-item">
                <a href="{{ route('pengeluaran.index') }}"
                   class="nav-link {{ request()->routeIs('pengeluaran.*') ? 'active' : '' }}">
                    <i class="bi bi-cash-stack me-2"></i>
                    Pengeluaran
                </a>
            </li>

            <li class="nav-item">
                <a href="{{ route('pemasukan.index') }}"
                   class="nav-link {{ request()->routeIs('pemasukan.*') ? 'active' : '' }}">
                    <i class="bi bi-cash-coin me-2"></i>
                    Pemasukan
                </a>
            </li>

        @endif

        <!-- LAPORAN -->
        <li class="mt-3 mb-2 text-white-50 small fw-bold">
            LAPORAN
        </li>

        <li class="nav-item">
            <a href="{{ route('laporan.stok') }}"
               class="nav-link {{ request()->routeIs('laporan.*') ? 'active' : '' }}">
                <i class="bi bi-file-earmark-text me-2"></i>
                Laporan
            </a>
        </li>

        <!-- PENGATURAN -->
        @if(auth()->user()->role === 'admin')

            <li class="mt-3 mb-2 text-white-50 small fw-bold">
                PENGATURAN
            </li>

            <li class="nav-item">
                <a href="{{ route('users.index') }}"
                   class="nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}">
                    <i class="bi bi-people me-2"></i>
                    Pengguna
                </a>
            </li>

            <li class="nav-item">
                <a href="{{ route('sampah.index') }}"
                   class="nav-link {{ request()->routeIs('sampah.*') ? 'active' : '' }}">
                    <i class="bi bi-trash3 me-2"></i>
                    Sampah
                </a>
            </li>

        @endif

    </ul>

</aside>
