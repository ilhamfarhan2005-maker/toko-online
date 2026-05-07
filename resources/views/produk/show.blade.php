@extends('layouts.app')

@section('title', $produk['nama'])

@section('styles')
<style>
    .produk-img-main {
        width: 100%;
        height: 420px;
        object-fit: cover;
        border-radius: 20px;
        box-shadow: 0 10px 40px rgba(0,0,0,0.1);
    }
    .badge-kategori {
        background: #eff6ff;
        color: #2563EB;
        font-size: 0.8rem;
        font-weight: 700;
        padding: 5px 14px;
        border-radius: 20px;
        display: inline-block;
        margin-bottom: 10px;
    }
    .produk-nama { font-size: 1.7rem; font-weight: 800; color: #1e293b; line-height: 1.3; }
    .harga-besar { font-size: 2rem; font-weight: 800; color: #2563EB; }
    .harga-asli-besar { font-size: 1rem; color: #94a3b8; text-decoration: line-through; }
    .badge-diskon {
        background: #fef2f2;
        color: #ef4444;
        font-size: 0.82rem;
        font-weight: 700;
        padding: 4px 12px;
        border-radius: 20px;
        display: inline-block;
    }

    .rating-besar { color: #f59e0b; font-size: 1rem; }
    .info-row { display: flex; align-items: center; gap: 8px; color: #64748b; font-size: 0.9rem; margin-bottom: 10px; }
    .info-row i { color: #2563EB; width: 18px; }

    .fitur-item {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 8px 0;
        border-bottom: 1px solid #f1f5f9;
        font-size: 0.9rem;
        color: #1e293b;
    }
    .fitur-item:last-child { border-bottom: none; }
    .fitur-item i { color: #2563EB; }

    .ukuran-btn {
        border: 2px solid #e2e8f0;
        background: #fff;
        color: #1e293b;
        border-radius: 10px;
        padding: 8px 18px;
        font-weight: 600;
        font-size: 0.88rem;
        cursor: pointer;
        transition: all 0.2s;
    }
    .ukuran-btn:hover, .ukuran-btn.selected {
        border-color: #2563EB;
        background: #eff6ff;
        color: #2563EB;
    }

    .stok-info {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: #f0fdf4;
        color: #16a34a;
        font-size: 0.82rem;
        font-weight: 600;
        padding: 5px 12px;
        border-radius: 20px;
    }
    .stok-info.low { background: #fff7ed; color: #ea580c; }

    .btn-beli {
        background: #2563EB;
        color: #fff;
        border: none;
        border-radius: 12px;
        padding: 14px 28px;
        font-weight: 700;
        font-size: 0.95rem;
        width: 100%;
        transition: all 0.2s;
        cursor: pointer;
    }
    .btn-beli:hover { background: #1d4ed8; transform: translateY(-1px); box-shadow: 0 6px 16px rgba(37,99,235,0.35); }

    .btn-wishlist {
        border: 2px solid #e2e8f0;
        background: #fff;
        color: #64748b;
        border-radius: 12px;
        padding: 14px 18px;
        font-size: 1rem;
        transition: all 0.2s;
        cursor: pointer;
    }
    .btn-wishlist:hover { border-color: #ef4444; color: #ef4444; }

    .tab-nav .nav-link {
        color: #64748b !important;
        font-weight: 600;
        border: none;
        border-bottom: 3px solid transparent;
        border-radius: 0;
        padding: 12px 20px;
        background: none !important;
    }
    .tab-nav .nav-link.active {
        color: #2563EB !important;
        border-bottom-color: #2563EB;
    }

    @media (max-width: 768px) {
        .produk-img-main { height: 260px; }
        .produk-nama { font-size: 1.3rem; }
        .harga-besar { font-size: 1.5rem; }
    }
</style>
@endsection

@section('content')
<div class="container py-4 pb-5">

    {{-- ===== BREADCRUMB ===== --}}
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb" style="font-size: 0.82rem;">
            <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-decoration-none" style="color:#2563EB">Beranda</a></li>
            <li class="breadcrumb-item"><a href="{{ route('produk.index') }}" class="text-decoration-none" style="color:#2563EB">Produk</a></li>
            <li class="breadcrumb-item active">{{ $produk['nama'] }}</li>
        </ol>
    </nav>

    {{-- ===== DETAIL PRODUK ===== --}}
    <div class="row g-5">

        {{-- Gambar Produk --}}
        <div class="col-lg-5">
            <img src="{{ $produk['gambar'] }}" alt="{{ $produk['nama'] }}" class="produk-img-main">
        </div>

        {{-- Info Produk --}}
        <div class="col-lg-7">
            {{-- Kategori & nama --}}
            <span class="badge-kategori">{{ $produk['kategori'] }}</span>
            <h1 class="produk-nama">{{ $produk['nama'] }}</h1>

            {{-- Rating --}}
            <div class="d-flex align-items-center gap-3 mb-3">
                <div class="rating-besar">
                    @for($i = 1; $i <= 5; $i++)
                        <i class="bi bi-star{{ $i <= round($produk['rating']) ? '-fill' : '' }}"></i>
                    @endfor
                </div>
                <span style="font-weight: 700; color: #1e293b;">{{ $produk['rating'] }}</span>
                <span style="color: #94a3b8; font-size: 0.88rem;">| {{ $produk['terjual'] }} terjual</span>
            </div>

            {{-- Harga --}}
            <div class="d-flex align-items-center gap-3 mb-3">
                <span class="harga-besar">Rp {{ number_format($produk['harga'], 0, ',', '.') }}</span>
                @if($produk['harga'] < $produk['harga_asli'])
                    <span class="harga-asli-besar">Rp {{ number_format($produk['harga_asli'], 0, ',', '.') }}</span>
                    @php $diskon = round((1 - $produk['harga'] / $produk['harga_asli']) * 100) @endphp
                    <span class="badge-diskon">Hemat {{ $diskon }}%</span>
                @endif
            </div>

            {{-- Stok --}}
            <div class="mb-3">
                @if($produk['stok'] > 10)
                    <span class="stok-info"><i class="bi bi-check-circle-fill"></i>Stok Tersedia ({{ $produk['stok'] }} unit)</span>
                @else
                    <span class="stok-info low"><i class="bi bi-exclamation-circle-fill"></i>Stok Terbatas ({{ $produk['stok'] }} unit)</span>
                @endif
            </div>

            <hr style="border-color: #f1f5f9;">

            {{-- Pilih Ukuran --}}
            <div class="mb-4">
                <label class="d-block mb-2" style="font-weight: 700; font-size: 0.9rem; color: #1e293b;">Pilih Ukuran:</label>
                <div class="d-flex flex-wrap gap-2">
                    @foreach(['S', 'M', 'L', 'XL', 'XXL'] as $uk)
                        <button class="ukuran-btn {{ $uk === 'M' ? 'selected' : '' }}" onclick="pilihUkuran(this)">{{ $uk }}</button>
                    @endforeach
                </div>
            </div>

            {{-- Jumlah --}}
            <div class="mb-4">
                <label class="d-block mb-2" style="font-weight: 700; font-size: 0.9rem; color: #1e293b;">Jumlah:</label>
                <div class="d-flex align-items-center gap-3">
                    <div class="d-flex align-items-center border rounded-3" style="overflow: hidden; border-color: #e2e8f0 !important;">
                        <button onclick="ubahQty(-1)" style="border: none; background: #f8fafc; padding: 10px 16px; font-weight: 700; color: #64748b; cursor: pointer; font-size: 1rem; transition: background 0.2s;" onmouseover="this.style.background='#e2e8f0'" onmouseout="this.style.background='#f8fafc'">−</button>
                        <span id="qty-display" style="padding: 10px 20px; font-weight: 700; font-size: 0.95rem; min-width: 50px; text-align: center;">1</span>
                        <button onclick="ubahQty(1)" style="border: none; background: #f8fafc; padding: 10px 16px; font-weight: 700; color: #64748b; cursor: pointer; font-size: 1rem; transition: background 0.2s;" onmouseover="this.style.background='#e2e8f0'" onmouseout="this.style.background='#f8fafc'">+</button>
                    </div>
                    <span style="color: #94a3b8; font-size: 0.85rem;">Maks. {{ $produk['stok'] }} unit</span>
                </div>
            </div>

            {{-- Tombol aksi --}}
            <div class="d-flex gap-2 mb-4">
                <button class="btn-beli flex-grow-1" onclick="alert('Fitur keranjang aktif! Produk ditambahkan.')">
                    <i class="bi bi-cart-plus me-2"></i>Tambah ke Keranjang
                </button>
                <button class="btn-wishlist">
                    <i class="bi bi-heart"></i>
                </button>
            </div>

            {{-- Info pengiriman --}}
            <div style="background: #f8fafc; border-radius: 14px; padding: 16px;">
                <div class="info-row"><i class="bi bi-truck"></i> Gratis ongkir untuk pembelian > Rp 150.000</div>
                <div class="info-row"><i class="bi bi-shield-check"></i> Garansi keaslian produk 100%</div>
                <div class="info-row" style="margin-bottom: 0;"><i class="bi bi-arrow-return-left"></i> Retur mudah dalam 7 hari</div>
            </div>
        </div>
    </div>

    {{-- ===== TAB DESKRIPSI & FITUR ===== --}}
    <div class="mt-5">
        <ul class="nav tab-nav border-bottom mb-4" id="produkTab">
            <li class="nav-item">
                <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#deskripsi">
                    <i class="bi bi-card-text me-2"></i>Deskripsi
                </button>
            </li>
            <li class="nav-item">
                <button class="nav-link" data-bs-toggle="tab" data-bs-target="#fitur">
                    <i class="bi bi-list-check me-2"></i>Fitur Produk
                </button>
            </li>
        </ul>
        <div class="tab-content">
            <div class="tab-pane fade show active" id="deskripsi">
                <p style="color: #475569; line-height: 1.8; max-width: 700px;">{{ $produk['deskripsi'] }}</p>
            </div>
            <div class="tab-pane fade" id="fitur">
                <div style="max-width: 500px;">
                    @foreach($produk['fitur'] as $fitur)
                    <div class="fitur-item">
                        <i class="bi bi-check-circle-fill"></i>
                        <span>{{ $fitur }}</span>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    {{-- ===== PRODUK TERKAIT ===== --}}
    @if(count($produkTerkait) > 0)
    <div class="mt-5">
        <div class="divider mb-3"></div>
        <h4 class="section-title mb-4">Produk Terkait</h4>
        <div class="row g-4">
            @foreach($produkTerkait as $terkait)
            <div class="col-sm-6 col-md-4">
                <div class="card h-100">
                    <div class="position-relative overflow-hidden">
                        <img src="{{ $terkait['gambar'] }}" class="card-img-top" alt="{{ $terkait['nama'] }}">
                        @if($terkait['harga'] < $terkait['harga_asli'])
                            @php $d = round((1 - $terkait['harga'] / $terkait['harga_asli']) * 100) @endphp
                            <span class="badge-produk">-{{ $d }}%</span>
                        @endif
                    </div>
                    <div class="card-body p-3">
                        <h6 style="font-weight: 600; font-size: 0.9rem; color: #1e293b; margin-bottom: 6px;">{{ $terkait['nama'] }}</h6>
                        <div class="harga">Rp {{ number_format($terkait['harga'], 0, ',', '.') }}</div>
                        <a href="{{ route('produk.show', $terkait['id']) }}" class="btn btn-outline-primary btn-sm mt-2 w-100">
                            <i class="bi bi-eye me-1"></i>Lihat Detail
                        </a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @endif

</div>
@endsection

@section('scripts')
<script>
    let qty = 1;
    const maxQty = {{ $produk['stok'] }};

    function ubahQty(delta) {
        qty = Math.max(1, Math.min(maxQty, qty + delta));
        document.getElementById('qty-display').textContent = qty;
    }

    function pilihUkuran(el) {
        document.querySelectorAll('.ukuran-btn').forEach(b => b.classList.remove('selected'));
        el.classList.add('selected');
    }
</script>
@endsection
