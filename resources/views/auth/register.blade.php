<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register | Business Center</title>

    @vite([
        'resources/css/app.css',
        'resources/js/app.js'
    ])

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
        }

        .login-left {
            position: relative;
            overflow: hidden;
            min-height: 100vh;
            background:
                radial-gradient(
                    circle at 10% 5%,
                    rgba(255, 255, 255, 0.08),
                    transparent 32%
                ),
                linear-gradient(
                    145deg,
                    #0649a8 0%,
                    #064da0 48%,
                    #003b91 100%
                );
        }

        .login-content {
            position: relative;
            z-index: 2;
            width: 100%;
            max-width: 700px;
            padding: 45px;
        }

        .circle {
            position: absolute;
            border: 1px solid rgba(255,255,255,.13);
            border-radius: 50%;
        }

        .circle-one {
            width: 500px;
            height: 500px;
            top: -230px;
            left: -180px;
        }

        .circle-two {
            width: 650px;
            height: 650px;
            bottom: -370px;
            right: -250px;
        }

        .circle-three {
            width: 220px;
            height: 220px;
            top: 12%;
            right: 5%;
            background: rgba(255,255,255,.04);
        }

        .school-logo {
            width: 190px;
            height: 190px;
            object-fit: contain;
            filter: drop-shadow(0 8px 15px rgba(0,0,0,.2));
        }

        .brand-label {
            display: inline-block;
            padding: 9px 18px;
            border: 1px solid rgba(255,255,255,.25);
            background: rgba(255,255,255,.1);
            border-radius: 30px;
            font-size: 11px;
            letter-spacing: 2px;
            font-weight: 600;
        }

        .feature-card {
            height: 100%;
            padding: 20px 12px;
            border-radius: 16px;
            background: rgba(255,255,255,.11);
            border: 1px solid rgba(255,255,255,.18);
            transition: .25s;
        }

        .feature-card:hover {
            background: rgba(255,255,255,.19);
            transform: translateY(-5px);
        }

        .feature-icon {
            width: 48px;
            height: 48px;
            margin: 0 auto 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: rgba(255,255,255,.18);
            border-radius: 13px;
            font-size: 23px;
        }

        .login-right {
            min-height: 100vh;
            background: #f5f7fb;
        }

        .login-card {
            border-radius: 20px;
        }

        .login-card .form-control {
            padding: 12px 14px;
            border-radius: 9px;
        }

        .login-button {
            padding: 12px;
            border-radius: 9px;
            font-weight: 600;
        }

        @media (max-width: 991px) {
            .login-right {
                min-height: 100vh;
            }
        }
    </style>
</head>

<body>

<div class="container-fluid">
    <div class="row">

        <!-- PANEL KIRI -->
        <div class="col-lg-7 d-none d-lg-flex align-items-center justify-content-center login-left">

            <div class="circle circle-one"></div>
            <div class="circle circle-two"></div>
            <div class="circle circle-three"></div>

            <div class="login-content text-center text-white">

                <div class="mb-4">
                    <span class="brand-label">
                        SISTEM STOK BARANG
                    </span>
                </div>

                <img
                    src="{{ asset('images/logo-smkn5.png') }}"
                    alt="Logo SMKN 5 Kabupaten Tangerang"
                    class="school-logo mb-3">

                <h1 class="fw-bold mb-2">
                    Business Center
                </h1>

                <h5 class="fw-normal mb-3">
                    SMKN 5 Kabupaten Tangerang
                </h5>

                <div class="mx-auto mb-4"
                     style="width: 65px; height: 4px; background: white; border-radius: 5px;">
                </div>

                <p class="mx-auto mb-5"
                   style="max-width: 510px; line-height: 1.9; color: rgba(255,255,255,.85);">
                    Platform pengelolaan inventaris untuk membantu
                    pencatatan stok, transaksi barang, dan laporan
                    Business Center secara terintegrasi.
                </p>

                <!-- FITUR SISTEM -->
                <div class="row g-3">

                    <div class="col-4">
                        <div class="feature-card">
                            <div class="feature-icon">
                                <i class="bi bi-box-seam"></i>
                            </div>
                            <div class="fw-bold mb-1">
                                Inventaris
                            </div>
                            <small style="color: rgba(255,255,255,.75);">
                                Pengelolaan Barang
                            </small>
                        </div>
                    </div>

                    <div class="col-4">
                        <div class="feature-card">
                            <div class="feature-icon">
                                <i class="bi bi-arrow-left-right"></i>
                            </div>
                            <div class="fw-bold mb-1">
                                Transaksi
                            </div>
                            <small style="color: rgba(255,255,255,.75);">
                                Barang Masuk & Keluar
                            </small>
                        </div>
                    </div>

                    <div class="col-4">
                        <div class="feature-card">
                            <div class="feature-icon">
                                <i class="bi bi-bar-chart-line"></i>
                            </div>
                            <div class="fw-bold mb-1">
                                Laporan
                            </div>
                            <small style="color: rgba(255,255,255,.75);">
                                Informasi Inventaris
                            </small>
                        </div>
                    </div>

                </div>

                <div class="mt-5"
                     style="font-size: 12px; color: rgba(255,255,255,.7);">
                    <i class="bi bi-mortarboard me-1"></i>
                    SMKN 5 Kabupaten Tangerang
                    <span class="mx-2">|</span>
                    Business Center
                </div>

            </div>
        </div>

        <!-- PANEL KANAN -->
        <div class="col-lg-5 d-flex align-items-center justify-content-center login-right py-4">

            <div class="card login-card shadow-lg border-0 w-100 mx-4"
                 style="max-width: 460px;">

                <div class="card-body p-5">

                    <div class="mb-4">
                        <div class="text-primary mb-3">
                            <i class="bi bi-person-plus-fill fs-1"></i>
                        </div>

                        <h3 class="fw-bold mb-2">
                            Buat Akun Baru
                        </h3>

                        <p class="text-muted mb-0">
                            Silakan lengkapi data untuk mendaftar ke sistem Business Center.
                        </p>
                    </div>

                    @if (session('error'))
                        <div class="alert alert-danger">
                            {{ session('error') }}
                        </div>
                    @endif

                    <form method="POST" action="{{ route('register') }}">
                        @csrf

                        <!-- NAMA -->
                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                Nama Lengkap
                            </label>

                            <input
                                type="text"
                                class="form-control @error('name') is-invalid @enderror"
                                name="name"
                                value="{{ old('name') }}"
                                placeholder="Masukkan nama lengkap"
                                required
                                autofocus>

                            @error('name')
                                <small class="text-danger">
                                    {{ $message }}
                                </small>
                            @enderror
                        </div>

                        <!-- EMAIL -->
                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                Email
                            </label>

                            <input
                                type="email"
                                class="form-control @error('email') is-invalid @enderror"
                                name="email"
                                value="{{ old('email') }}"
                                placeholder="Masukkan email"
                                required>

                            @error('email')
                                <small class="text-danger">
                                    {{ $message }}
                                </small>
                            @enderror
                        </div>

                        <!-- PASSWORD -->
                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                Password
                            </label>

                            <input
                                type="password"
                                class="form-control @error('password') is-invalid @enderror"
                                name="password"
                                placeholder="Buat password"
                                required>

                            @error('password')
                                <small class="text-danger">
                                    {{ $message }}
                                </small>
                            @enderror
                        </div>

                        <!-- KONFIRMASI PASSWORD -->
                        <div class="mb-4">
                            <label class="form-label fw-semibold">
                                Konfirmasi Password
                            </label>

                            <input
                                type="password"
                                class="form-control"
                                name="password_confirmation"
                                placeholder="Ulangi password"
                                required>
                        </div>

                        <button class="btn btn-primary w-100 login-button">
                            <i class="bi bi-person-plus me-2"></i>
                            Daftar
                        </button>
                    </form>

                    <div class="text-center mt-4">
                        <span class="text-muted">
                            Sudah punya akun?
                        </span>

                        <a href="{{ route('login') }}"
                           class="text-primary text-decoration-none fw-semibold">
                            Login sekarang
                        </a>
                    </div>

                    <hr class="my-4">

                    <p class="text-center text-muted mb-0"
                       style="font-size: 12px;">
                        Business Center &copy; {{ date('Y') }}
                        <br>
                        SMKN 5 Kabupaten Tangerang
                    </p>

                </div>
            </div>

        </div>

    </div>
</div>

</body>
</html>
