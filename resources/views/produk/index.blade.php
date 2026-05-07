@extends('layouts.app')

@section('title', 'Daftar Produk')

@section('styles')
<style>
    .page-header {
        background: linear-gradient(135deg, #eff6ff 0%, #dbeafe 100%);
        padding: 40px 0;
        margin-bottom: 40px;
    }
    .page-header h1 { font-size: 2rem; font-weight: 800; color: #1e293b; }
    .page-header p { color: #64748b; margin: 0; }

    .filter-btn {
        border: 1.5px solid #e2e8f0;
        background: #fff;
        color: #64748b;
        border-radius: 30px;
        padding: 7px 20px;
        font-size: 0.85rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.2s;
        text-decoration: none;
        display: inline-block;
    }
    .filter-btn:hover, .filter-btn.active {
        background: #2563EB;
        border-color: #2563EB;
        color: #fff;
    }

    .produk-count {
        color: #64748b;
        font-size: 0.88rem;
        font-weight: 500;
    }

    .rating-star { color: #f59e0b; font-size: 0.78rem; }
    .terjual { color: #94a3b8; font-size: 0.75rem; }

    .empty-state {
        text-align: center;
        padding: 80px 20px;
        color: #94a3b8;
    }
    .empty-state i { font-size: 4rem; margin-bottom: 16px; display: block; }
</style>
@endsection

@section('content')

{{-- ===== PAGE HEADER ===== --}}
<div class="page-header">
    <div class="container">
        <nav aria-label="breadcrumb" class="mb-2">
            <ol class="breadcrumb" style="font-size: 0.82rem;">
                <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-decoration-none" style="color:#2563EB">Beranda</a></li>
                <li class="breadcrumb-item active">Produk</li>
            </ol>
        </nav>
        <h1><i class="bi bi-grid me-2" style="color:#2563EB"></i>Semua Produk</h1>
        <p>Temukan produk fashion terbaik pilihan kami</p>
    </div>
</div>

<div class="container pb-5">

    {{-- ===== FILTER KATEGORI ===== --}}
    <div class="d-flex flex-wrap gap-2 align-items-center mb-4">
        <span style="font-weight: 600; font-size: 0.88rem; color: #1e293b; margin-right: 4px;">
            <i class="bi bi-funnel me-1"></i>Filter:
        </span>
        <a href="{{ route('produk.index') }}"
           class="filter-btn {{ $kategoriAktif === 'Semua' ? 'active' : '' }}">
            Semua
        </a>
        @foreach($kategoriList as $kat)
        <a href="{{ route('produk.index', ['kategori' => $kat]) }}"
           class="filter-btn {{ $kategoriAktif === $kat ? 'active' : '' }}">
            {{ $kat }}
        </a>
        @endforeach
    </div>

    {{-- Jumlah produk --}}
    <p class="produk-count mb-4">
        Menampilkan <strong>{{ count($produkList) }}</strong> produk
        @if($kategoriAktif !== 'Semua') dalam kategori <strong>{{ $kategoriAktif }}</strong> @endif
    </p>

    {{-- ===== DAFTAR PRODUK ===== --}}
    @if(count($produkList) > 0)
    <div class="row g-4">
        @foreach($produkList as $produk)
        <div class="col-6 col-md-4 col-lg-3">
            <div class="card h-100">
                {{-- Gambar produk --}}
                <div class="position-relative overflow-hidden">
                    <img src="{{ $produk['gambar'] }}" class="card-img-top" alt="{{ $produk['nama'] }}">
                    {{-- Badge diskon --}}
                    @if($produk['harga'] < $produk['harga_asli'])
                        @php $diskon = round((1 - $produk['harga'] / $produk['harga_asli']) * 100) @endphp
                        <span class="badge-produk">-{{ $diskon }}%</span>
                    @endif
                    {{-- Badge stok menipis --}}
                    @if($produk['stok'] <= 10)
                        <span style="position:absolute; bottom:10px; right:10px; background:rgba(239,68,68,0.9); color:#fff; font-size:0.7rem; font-weight:700; padding:3px 8px; border-radius:20px;">
                            Stok Terbatas
                        </span>
                    @endif
                </div>

                <div class="card-body d-flex flex-column p-3">
                    {{-- Kategori badge --}}
                    <span style="font-size: 0.72rem; color: #2563EB; font-weight: 600; background: #eff6ff; padding: 2px 8px; border-radius: 20px; display: inline-block; width: fit-content; margin-bottom: 6px;">
                        {{ $produk['kategori'] }}
                    </span>

                    {{-- Nama produk --}}
                    <h6 class="card-title mb-1" style="font-size: 0.88rem; font-weight: 600; line-height: 1.4; color: #1e293b;">
                        {{ $produk['nama'] }}
                    </h6>

                    {{-- Rating & terjual --}}
                    <div class="d-flex align-items-center gap-2 mb-2">
                        <span class="rating-star">
                            @for($i = 1; $i <= 5; $i++)
                                <i class="bi bi-star{{ $i <= round($produk['rating']) ? '-fill' : '' }}"></i>
                            @endfor
                        </span>
                        <span class="terjual">{{ $produk['terjual'] }} terjual</span>
                    </div>

                    {{-- Harga --}}
                    <div class="mt-auto">
                        @if($produk['harga'] < $produk['harga_asli'])
                            <div class="harga-asli">Rp {{ number_format($produk['harga_asli'], 0, ',', '.') }}</div>
                        @endif
                        <div class="harga">Rp {{ number_format($produk['harga'], 0, ',', '.') }}</div>
                    </div>

                    {{-- Tombol detail --}}
                    <a href="{{ route('produk.show', $produk['id']) }}" class="btn btn-primary btn-sm mt-2 w-100">
                        <i class="bi bi-eye me-1"></i>Lihat Detail
                    </a>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    @else
    {{-- Tampilan jika produk tidak ditemukan --}}
    <div class="empty-state">
        <i class="bi bi-box-seam text-muted"></i>
        <h5 style="color: #1e293b; font-weight: 700;">Produk Tidak Ditemukan</h5>
        <p>Belum ada produk dalam kategori <strong>{{ $kategoriAktif }}</strong>.</p>
        <a href="{{ route('produk.index') }}" class="btn btn-primary mt-2">
            <i class="bi bi-arrow-left me-1"></i>Lihat Semua Produk
        </a>
    </div>
    @endif

</div>
@endsection
