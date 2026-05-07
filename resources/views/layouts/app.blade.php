<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'TokoKita') — Belanja Mudah & Terpercaya</title>

    {{-- Bootstrap 5 CSS --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    {{-- Bootstrap Icons --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    {{-- Google Fonts: Poppins --}}
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        /* ===== GLOBAL ===== */
        * { font-family: 'Poppins', sans-serif; }
        :root {
            --primary: #2563EB;
            --primary-dark: #1d4ed8;
            --primary-light: #eff6ff;
            --accent: #f59e0b;
            --dark: #1e293b;
            --gray: #64748b;
            --light-gray: #f8fafc;
            --border: #e2e8f0;
        }
        body { background-color: #ffffff; color: var(--dark); }

        /* ===== NAVBAR ===== */
        .navbar {
            background: #fff !important;
            border-bottom: 1px solid var(--border);
            padding: 14px 0;
            position: sticky;
            top: 0;
            z-index: 1000;
            box-shadow: 0 1px 12px rgba(0,0,0,0.06);
        }
        .navbar-brand {
            font-size: 1.4rem;
            font-weight: 700;
            color: var(--primary) !important;
            letter-spacing: -0.5px;
        }
        .navbar-brand span { color: var(--dark); }
        .nav-link {
            font-weight: 500;
            color: var(--gray) !important;
            padding: 6px 14px !important;
            border-radius: 8px;
            transition: all 0.2s;
            font-size: 0.92rem;
        }
        .nav-link:hover, .nav-link.active {
            color: var(--primary) !important;
            background-color: var(--primary-light);
        }
        .btn-cart {
            background: var(--primary-light);
            color: var(--primary);
            border: none;
            border-radius: 10px;
            padding: 8px 16px;
            font-weight: 600;
            font-size: 0.88rem;
            transition: all 0.2s;
        }
        .btn-cart:hover { background: var(--primary); color: #fff; }
        .cart-badge {
            background: var(--accent);
            color: #fff;
            font-size: 0.65rem;
            padding: 2px 5px;
            border-radius: 20px;
            font-weight: 700;
        }

        /* ===== BUTTONS ===== */
        .btn-primary {
            background: var(--primary);
            border-color: var(--primary);
            border-radius: 10px;
            font-weight: 600;
            padding: 10px 24px;
            transition: all 0.2s;
        }
        .btn-primary:hover { background: var(--primary-dark); border-color: var(--primary-dark); transform: translateY(-1px); box-shadow: 0 4px 12px rgba(37,99,235,0.3); }
        .btn-outline-primary { border-color: var(--primary); color: var(--primary); border-radius: 10px; font-weight: 600; padding: 10px 24px; transition: all 0.2s; }
        .btn-outline-primary:hover { background: var(--primary); border-color: var(--primary); transform: translateY(-1px); }

        /* ===== CARDS ===== */
        .card {
            border: 1px solid var(--border);
            border-radius: 16px;
            transition: all 0.25s;
            overflow: hidden;
        }
        .card:hover { transform: translateY(-4px); box-shadow: 0 12px 30px rgba(0,0,0,0.1); }
        .card-img-top { height: 220px; object-fit: cover; transition: transform 0.3s; }
        .card:hover .card-img-top { transform: scale(1.04); }

        /* ===== BADGE ===== */
        .badge-produk {
            position: absolute;
            top: 12px;
            left: 12px;
            background: var(--accent);
            color: #fff;
            font-size: 0.72rem;
            font-weight: 700;
            padding: 4px 10px;
            border-radius: 20px;
            z-index: 1;
        }

        /* ===== HARGA ===== */
        .harga { color: var(--primary); font-weight: 700; font-size: 1.1rem; }
        .harga-asli { color: var(--gray); font-size: 0.82rem; text-decoration: line-through; }

        /* ===== SECTION ===== */
        .section-title { font-weight: 700; font-size: 1.6rem; color: var(--dark); }
        .section-subtitle { color: var(--gray); font-size: 0.95rem; }
        .divider { width: 50px; height: 4px; background: var(--primary); border-radius: 4px; }

        /* ===== FOOTER ===== */
        footer {
            background: var(--dark);
            color: #cbd5e1;
            padding: 50px 0 20px;
            margin-top: 80px;
        }
        footer h6 { color: #fff; font-weight: 700; margin-bottom: 16px; font-size: 0.95rem; text-transform: uppercase; letter-spacing: 0.5px; }
        footer a { color: #94a3b8; text-decoration: none; font-size: 0.88rem; display: block; margin-bottom: 8px; transition: color 0.2s; }
        footer a:hover { color: #fff; }
        .footer-brand { font-size: 1.4rem; font-weight: 700; color: #fff; }
        .footer-brand span { color: var(--primary); }
        .footer-desc { color: #94a3b8; font-size: 0.88rem; line-height: 1.7; }
        .footer-bottom { border-top: 1px solid #334155; margin-top: 30px; padding-top: 20px; font-size: 0.82rem; color: #64748b; }
        .social-icon {
            width: 36px; height: 36px;
            background: #334155;
            border-radius: 10px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: #94a3b8;
            font-size: 1rem;
            transition: all 0.2s;
            text-decoration: none;
            margin-right: 6px;
        }
        .social-icon:hover { background: var(--primary); color: #fff; }

        /* ===== ALERT ===== */
        .alert { border-radius: 12px; border: none; }

        /* ===== RESPONSIVE ===== */
        @media (max-width: 768px) {
            .section-title { font-size: 1.3rem; }
            .card-img-top { height: 180px; }
        }
    </style>

    @yield('styles')
</head>
<body>

{{-- ===== NAVBAR ===== --}}
<nav class="navbar navbar-expand-lg navbar-light">
    <div class="container">
        {{-- Logo --}}
        <a class="navbar-brand" href="{{ route('home') }}">
            <i class="bi bi-bag-heart-fill me-1"></i>Toko<span>Kita</span>
        </a>

        {{-- Hamburger untuk mobile --}}
        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMain">
            <span class="navbar-toggler-icon"></span>
        </button>

        {{-- Menu navigasi --}}
        <div class="collapse navbar-collapse" id="navbarMain">
            <ul class="navbar-nav mx-auto">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">
                        <i class="bi bi-house me-1"></i>Beranda
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('produk.*') ? 'active' : '' }}" href="{{ route('produk.index') }}">
                        <i class="bi bi-grid me-1"></i>Produk
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('tentang.index') ? 'active' : '' }}" href="{{ route('tentang.index') }}">
                        <i class="bi bi-info-circle me-1"></i>Tentang
                    </a>
                </li>
            </ul>

            {{-- Tombol Keranjang --}}
            <a href="{{ route('keranjang.index') }}" class="btn btn-cart {{ request()->routeIs('keranjang.index') ? 'active' : '' }}">
                <i class="bi bi-cart3 me-1"></i>Keranjang
                <span class="cart-badge ms-1">3</span>
            </a>
        </div>
    </div>
</nav>

{{-- ===== MAIN CONTENT ===== --}}
<main>
    {{-- Flash message error --}}
    @if(session('error'))
        <div class="container mt-3">
            <div class="alert alert-danger alert-dismissible fade show">
                <i class="bi bi-exclamation-circle me-2"></i>{{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        </div>
    @endif

    @yield('content')
</main>

{{-- ===== FOOTER ===== --}}
<footer>
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-4 col-md-6">
                <div class="footer-brand mb-3">
                    <i class="bi bi-bag-heart-fill me-1"></i>Toko<span>Kita</span>
                </div>
                <p class="footer-desc">Platform belanja online terpercaya dengan ribuan produk pilihan. Kualitas terjamin, harga bersaing, pengiriman cepat ke seluruh Indonesia.</p>
                <div class="mt-3">
                    <a href="#" class="social-icon"><i class="bi bi-instagram"></i></a>
                    <a href="#" class="social-icon"><i class="bi bi-facebook"></i></a>
                    <a href="#" class="social-icon"><i class="bi bi-twitter-x"></i></a>
                    <a href="#" class="social-icon"><i class="bi bi-whatsapp"></i></a>
                </div>
            </div>
            <div class="col-lg-2 col-md-6">
                <h6>Navigasi</h6>
                <a href="{{ route('home') }}">Beranda</a>
                <a href="{{ route('produk.index') }}">Produk</a>
                <a href="{{ route('keranjang.index') }}">Keranjang</a>
                <a href="{{ route('tentang.index') }}">Tentang Kami</a>
            </div>
            <div class="col-lg-3 col-md-6">
                <h6>Kategori</h6>
                <a href="{{ route('produk.index', ['kategori' => 'Atasan']) }}">Atasan</a>
                <a href="{{ route('produk.index', ['kategori' => 'Bawahan']) }}">Bawahan</a>
                <a href="{{ route('produk.index', ['kategori' => 'Sepatu']) }}">Sepatu</a>
                <a href="{{ route('produk.index', ['kategori' => 'Tas']) }}">Tas</a>
                <a href="{{ route('produk.index', ['kategori' => 'Aksesoris']) }}">Aksesoris</a>
            </div>
            <div class="col-lg-3 col-md-6">
                <h6>Hubungi Kami</h6>
                <p class="footer-desc">
                    <i class="bi bi-geo-alt me-2 text-primary"></i>Jl. Pahlawan No. 88, Surabaya<br>
                    <i class="bi bi-telephone me-2 text-primary"></i>+62 812-3456-7890<br>
                    <i class="bi bi-envelope me-2 text-primary"></i>halo@tokokita.id<br>
                    <i class="bi bi-clock me-2 text-primary"></i>Senin–Sabtu, 08.00–20.00
                </p>
            </div>
        </div>
        <div class="footer-bottom d-flex flex-wrap justify-content-between align-items-center">
            <span>© {{ date('Y') }} TokoKita. Hak cipta dilindungi.</span>
            <span>Dibuat dengan <i class="bi bi-heart-fill text-danger"></i> menggunakan Laravel & Bootstrap 5</span>
        </div>
    </div>
</footer>

{{-- Bootstrap 5 JS --}}
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

@yield('scripts')
</body>
</html>
