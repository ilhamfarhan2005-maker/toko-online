@extends('layouts.app')

@section('title', 'Beranda')

@section('styles')
<style>
    /* ===== HERO ===== */
    .hero-section {
        background: linear-gradient(135deg, #eff6ff 0%, #dbeafe 50%, #bfdbfe 100%);
        padding: 80px 0 60px;
        position: relative;
        overflow: hidden;
    }
    .hero-section::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -10%;
        width: 500px;
        height: 500px;
        background: radial-gradient(circle, rgba(37,99,235,0.08) 0%, transparent 70%);
        border-radius: 50%;
    }
    .hero-badge {
        background: rgba(37,99,235,0.1);
        color: #2563EB;
        font-size: 0.82rem;
        font-weight: 600;
        padding: 6px 16px;
        border-radius: 20px;
        display: inline-block;
        margin-bottom: 16px;
    }
    .hero-title {
        font-size: 2.8rem;
        font-weight: 800;
        color: #1e293b;
        line-height: 1.2;
        margin-bottom: 16px;
    }
    .hero-title span { color: #2563EB; }
    .hero-desc { color: #64748b; font-size: 1.05rem; line-height: 1.7; margin-bottom: 28px; }
    .hero-img {
        border-radius: 20px;
        box-shadow: 0 20px 60px rgba(37,99,235,0.15);
        width: 100%;
        object-fit: cover;
        height: 380px;
    }

    /* ===== STATS ===== */
    .stats-section {
        background: #fff;
        box-shadow: 0 -4px 30px rgba(0,0,0,0.06);
        padding: 28px 0;
    }
    .stat-item { text-align: center; }
    .stat-angka { font-size: 1.8rem; font-weight: 800; color: #2563EB; line-height: 1; }
    .stat-label { font-size: 0.82rem; color: #64748b; margin-top: 4px; font-weight: 500; }

    /* ===== PROMO BANNER ===== */
    .promo-banner {
        background: linear-gradient(135deg, #2563EB, #1d4ed8);
        border-radius: 20px;
        padding: 40px;
        color: #fff;
        position: relative;
        overflow: hidden;
    }
    .promo-banner::after {
        content: '';
        position: absolute;
        right: -30px;
        top: -30px;
        width: 200px;
        height: 200px;
        background: rgba(255,255,255,0.06);
        border-radius: 50%;
    }
    .promo-badge {
        background: #f59e0b;
        color: #fff;
        font-size: 0.78rem;
        font-weight: 700;
        padding: 4px 12px;
        border-radius: 20px;
        display: inline-block;
        margin-bottom: 12px;
    }
    .promo-title { font-size: 1.8rem; font-weight: 800; margin-bottom: 8px; }
    .btn-promo {
        background: #fff;
        color: #2563EB;
        border: none;
        border-radius: 10px;
        padding: 10px 24px;
        font-weight: 700;
        font-size: 0.9rem;
        transition: all 0.2s;
        text-decoration: none;
        display: inline-block;
        margin-top: 16px;
    }
    .btn-promo:hover { background: #f1f5f9; transform: translateY(-1px); color: #1d4ed8; }

    /* ===== KATEGORI ===== */
    .kategori-card {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 24px 16px;
        text-align: center;
        cursor: pointer;
        transition: all 0.2s;
        text-decoration: none;
        display: block;
        color: inherit;
    }
    .kategori-card:hover {
        background: #eff6ff;
        border-color: #2563EB;
        transform: translateY(-3px);
        color: inherit;
    }
    .kategori-icon {
        font-size: 2rem;
        margin-bottom: 10px;
        display: block;
    }
    .kategori-nama { font-weight: 600; font-size: 0.88rem; color: #1e293b; }

    @media (max-width: 768px) {
        .hero-title { font-size: 1.9rem; }
        .hero-img { height: 240px; }
        .promo-title { font-size: 1.3rem; }
    }
</style>
@endsection

@section('content')

{{-- ===== HERO SECTION ===== --}}
<section class="hero-section">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <div class="hero-badge">🎉 Selamat Datang di TokoKita</div>
                <h1 class="hero-title">
                    Belanja Lebih <span>Mudah</span> & Lebih Hemat
                </h1>
                <p class="hero-desc">
                    Temukan ribuan produk fashion berkualitas dengan harga terbaik. Pengiriman cepat, produk original, dan layanan pelanggan 24 jam.
                </p>
                <div class="d-flex flex-wrap gap-3">
                    <a href="{{ route('produk.index') }}" class="btn btn-primary">
                        <i class="bi bi-grid me-2"></i>Belanja Sekarang
                    </a>
                    <a href="{{ route('tentang.index') }}" class="btn btn-outline-primary">
                        <i class="bi bi-info-circle me-2"></i>Tentang Kami
                    </a>
                </div>
            </div>
            <div class="col-lg-6">
                <img src="https://images.unsplash.com/photo-1441984904996-e0b6ba687e04?w=700&h=400&fit=crop"
                     alt="Toko Online Fashion" class="hero-img">
            </div>
        </div>
    </div>
</section>

{{-- ===== STATISTIK ===== --}}
<section class="stats-section">
    <div class="container">
        <div class="row g-3">
            @foreach($stats as $stat)
            <div class="col-6 col-md-3">
                <div class="stat-item">
                    <div class="stat-angka">{{ $stat['angka'] }}</div>
                    <div class="stat-label">{{ $stat['label'] }}</div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ===== KATEGORI ===== --}}
<section class="py-5 mt-3">
    <div class="container">
        <div class="text-center mb-4">
            <div class="divider mx-auto mb-3"></div>
            <h2 class="section-title">Belanja Berdasarkan Kategori</h2>
            <p class="section-subtitle">Temukan produk sesuai kebutuhanmu</p>
        </div>
        <div class="row g-3">
            <div class="col-6 col-sm-4 col-md-2">
                <a href="{{ route('produk.index', ['kategori' => 'Semua']) }}" class="kategori-card">
                    <span class="kategori-icon">🛍️</span>
                    <span class="kategori-nama">Semua</span>
                </a>
            </div>
            <div class="col-6 col-sm-4 col-md-2">
                <a href="{{ route('produk.index', ['kategori' => 'Atasan']) }}" class="kategori-card">
                    <span class="kategori-icon">👕</span>
                    <span class="kategori-nama">Atasan</span>
                </a>
            </div>
            <div class="col-6 col-sm-4 col-md-2">
                <a href="{{ route('produk.index', ['kategori' => 'Bawahan']) }}" class="kategori-card">
                    <span class="kategori-icon">👖</span>
                    <span class="kategori-nama">Bawahan</span>
                </a>
            </div>
            <div class="col-6 col-sm-4 col-md-2">
                <a href="{{ route('produk.index', ['kategori' => 'Sepatu']) }}" class="kategori-card">
                    <span class="kategori-icon">👟</span>
                    <span class="kategori-nama">Sepatu</span>
                </a>
            </div>
            <div class="col-6 col-sm-4 col-md-2">
                <a href="{{ route('produk.index', ['kategori' => 'Tas']) }}" class="kategori-card">
                    <span class="kategori-icon">👜</span>
                    <span class="kategori-nama">Tas</span>
                </a>
            </div>
            <div class="col-6 col-sm-4 col-md-2">
                <a href="{{ route('produk.index', ['kategori' => 'Aksesoris']) }}" class="kategori-card">
                    <span class="kategori-icon">🧢</span>
                    <span class="kategori-nama">Aksesoris</span>
                </a>
            </div>
        </div>
    </div>
</section>

{{-- ===== PRODUK UNGGULAN ===== --}}
<section class="py-3 pb-5" style="background: #f8fafc;">
    <div class="container py-4">
        <div class="d-flex justify-content-between align-items-end mb-4">
            <div>
                <div class="divider mb-3"></div>
                <h2 class="section-title mb-1">Produk Unggulan</h2>
                <p class="section-subtitle mb-0">Pilihan terbaik minggu ini</p>
            </div>
            <a href="{{ route('produk.index') }}" class="btn btn-outline-primary btn-sm">
                Lihat Semua <i class="bi bi-arrow-right ms-1"></i>
            </a>
        </div>
        <div class="row g-4">
            @foreach($produkUnggulan as $produk)
            <div class="col-sm-6 col-lg-3">
                <div class="card h-100">
                    <div class="position-relative overflow-hidden">
                        <img src="{{ $produk['gambar'] }}" class="card-img-top" alt="{{ $produk['nama'] }}">
                        @if(isset($produk['badge']))
                            <span class="badge-produk">{{ $produk['badge'] }}</span>
                        @endif
                    </div>
                    <div class="card-body d-flex flex-column p-3">
                        <h6 class="card-title fw-600 mb-1" style="font-size: 0.9rem; font-weight: 600;">{{ $produk['nama'] }}</h6>
                        <div class="harga mt-auto">Rp {{ number_format($produk['harga'], 0, ',', '.') }}</div>
                        <a href="{{ route('produk.show', $produk['id']) }}" class="btn btn-primary btn-sm mt-2 w-100">
                            <i class="bi bi-eye me-1"></i>Lihat Detail
                        </a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ===== PROMO BANNER ===== --}}
<section class="py-5">
    <div class="container">
        <div class="promo-banner">
            <div class="row align-items-center">
                <div class="col-lg-8">
                    <span class="promo-badge">⚡ Promo Spesial</span>
                    <h3 class="promo-title">Gratis Ongkir untuk Pembelian di Atas Rp 150.000!</h3>
                    <p style="color: rgba(255,255,255,0.8); font-size: 0.95rem; margin: 0;">
                        Berlaku untuk semua produk, pengiriman ke seluruh Indonesia. Gunakan kode: <strong>GRATISONGKIR</strong>
                    </p>
                    <a href="{{ route('produk.index') }}" class="btn-promo">
                        <i class="bi bi-bag me-2"></i>Belanja Sekarang
                    </a>
                </div>
                <div class="col-lg-4 text-center d-none d-lg-block">
                    <span style="font-size: 6rem;">🚚</span>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection
