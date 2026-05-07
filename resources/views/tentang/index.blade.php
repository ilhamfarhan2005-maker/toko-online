@extends('layouts.app')

@section('title', 'Tentang Kami')

@section('styles')
<style>
    .page-header {
        background: linear-gradient(135deg, #eff6ff 0%, #dbeafe 100%);
        padding: 60px 0;
        margin-bottom: 60px;
        text-align: center;
    }
    .page-header h1 { font-size: 2.2rem; font-weight: 800; color: #1e293b; }
    .page-header p { color: #64748b; font-size: 1rem; max-width: 500px; margin: 0 auto; }

    .keunggulan-card {
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 18px;
        padding: 28px 24px;
        text-align: center;
        transition: all 0.25s;
        height: 100%;
    }
    .keunggulan-card:hover {
        border-color: #2563EB;
        transform: translateY(-4px);
        box-shadow: 0 12px 30px rgba(37,99,235,0.1);
    }
    .keunggulan-icon {
        width: 64px;
        height: 64px;
        background: #eff6ff;
        border-radius: 16px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 16px;
        font-size: 1.6rem;
        color: #2563EB;
        transition: all 0.25s;
    }
    .keunggulan-card:hover .keunggulan-icon { background: #2563EB; color: #fff; }
    .keunggulan-judul { font-weight: 700; font-size: 0.95rem; color: #1e293b; margin-bottom: 8px; }
    .keunggulan-desc { font-size: 0.85rem; color: #64748b; line-height: 1.6; margin: 0; }

    /* Tim */
    .tim-card {
        text-align: center;
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 18px;
        padding: 28px 20px;
        transition: all 0.25s;
    }
    .tim-card:hover { transform: translateY(-4px); box-shadow: 0 12px 30px rgba(0,0,0,0.08); }
    .tim-foto {
        width: 90px;
        height: 90px;
        border-radius: 50%;
        object-fit: cover;
        border: 3px solid #e2e8f0;
        margin: 0 auto 14px;
        display: block;
        transition: border-color 0.2s;
    }
    .tim-card:hover .tim-foto { border-color: #2563EB; }
    .tim-nama { font-weight: 700; color: #1e293b; margin-bottom: 4px; font-size: 0.95rem; }
    .tim-jabatan { font-size: 0.82rem; color: #2563EB; font-weight: 600; }

    /* Timeline */
    .timeline { position: relative; padding-left: 30px; }
    .timeline::before {
        content: '';
        position: absolute;
        left: 10px;
        top: 0;
        bottom: 0;
        width: 2px;
        background: linear-gradient(to bottom, #2563EB, #bfdbfe);
    }
    .timeline-item { position: relative; margin-bottom: 28px; }
    .timeline-dot {
        position: absolute;
        left: -25px;
        top: 4px;
        width: 14px;
        height: 14px;
        background: #2563EB;
        border-radius: 50%;
        border: 3px solid #fff;
        box-shadow: 0 0 0 2px #2563EB;
    }
    .timeline-tahun { font-weight: 800; color: #2563EB; font-size: 1rem; margin-bottom: 4px; }
    .timeline-judul { font-weight: 700; color: #1e293b; margin-bottom: 4px; font-size: 0.9rem; }
    .timeline-desc { font-size: 0.85rem; color: #64748b; line-height: 1.6; margin: 0; }

    /* CTA Section */
    .cta-section {
        background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
        border-radius: 24px;
        padding: 60px 40px;
        text-align: center;
        color: #fff;
        margin-bottom: 20px;
    }
    .cta-title { font-size: 2rem; font-weight: 800; margin-bottom: 12px; }
    .cta-desc { color: #94a3b8; font-size: 0.95rem; margin-bottom: 28px; }

    @media (max-width: 768px) {
        .page-header h1 { font-size: 1.6rem; }
        .cta-title { font-size: 1.4rem; }
        .cta-section { padding: 40px 20px; }
    }
</style>
@endsection

@section('content')

<div class="page-header">
    <div class="container">
        <nav aria-label="breadcrumb" class="mb-3 d-flex justify-content-center">
            <ol class="breadcrumb" style="font-size: 0.82rem;">
                <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-decoration-none" style="color:#2563EB">Beranda</a></li>
                <li class="breadcrumb-item active">Tentang Kami</li>
            </ol>
        </nav>
        <h1><i class="bi bi-info-circle me-2" style="color:#2563EB"></i>Tentang TokoKita</h1>
        <p class="mt-2">Kami hadir untuk membuat pengalaman belanja online kamu lebih mudah, menyenangkan, dan terpercaya.</p>
    </div>
</div>

<div class="container pb-5">

    {{-- ===== CERITA KAMI ===== --}}
    <div class="row align-items-center g-5 mb-5">
        <div class="col-lg-6">
            <div class="divider mb-3"></div>
            <h2 class="section-title mb-3">Cerita di Balik TokoKita</h2>
            <p style="color: #475569; line-height: 1.8; font-size: 0.95rem;">
                TokoKita lahir pada tahun 2020 dari sebuah mimpi sederhana: membuat belanja fashion online yang mudah, terpercaya, dan terjangkau untuk semua orang Indonesia.
            </p>
            <p style="color: #475569; line-height: 1.8; font-size: 0.95rem;">
                Kami percaya bahwa setiap orang berhak tampil percaya diri dengan pakaian berkualitas tanpa harus menguras kantong. Dengan lebih dari 500 produk pilihan dan ribuan pelanggan yang puas, kami terus berkembang.
            </p>
            <div class="row g-3 mt-2">
                <div class="col-6">
                    <div style="background: #eff6ff; border-radius: 14px; padding: 18px; text-align: center;">
                        <div style="font-size: 1.8rem; font-weight: 800; color: #2563EB;">500+</div>
                        <div style="font-size: 0.82rem; color: #64748b; font-weight: 500;">Produk Fashion</div>
                    </div>
                </div>
                <div class="col-6">
                    <div style="background: #eff6ff; border-radius: 14px; padding: 18px; text-align: center;">
                        <div style="font-size: 1.8rem; font-weight: 800; color: #2563EB;">10rb+</div>
                        <div style="font-size: 0.82rem; color: #64748b; font-weight: 500;">Pelanggan Puas</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-6">
            <img src="https://images.unsplash.com/photo-1556742049-0cfed4f6a45d?w=600&h=400&fit=crop"
                 alt="Tim TokoKita" style="width:100%; border-radius: 20px; box-shadow: 0 16px 50px rgba(0,0,0,0.1);">
        </div>
    </div>

    {{-- ===== KEUNGGULAN ===== --}}
    <div class="py-4 mb-5">
        <div class="text-center mb-4">
            <div class="divider mx-auto mb-3"></div>
            <h2 class="section-title">Mengapa Pilih TokoKita?</h2>
            <p class="section-subtitle">Kami berkomitmen memberikan pengalaman terbaik</p>
        </div>
        <div class="row g-4">
            @foreach($keunggulan as $k)
            <div class="col-sm-6 col-lg-3">
                <div class="keunggulan-card">
                    <div class="keunggulan-icon">
                        <i class="{{ $k['ikon'] }}"></i>
                    </div>
                    <h6 class="keunggulan-judul">{{ $k['judul'] }}</h6>
                    <p class="keunggulan-desc">{{ $k['deskripsi'] }}</p>
                </div>
            </div>
            @endforeach
        </div>
    </div>

    {{-- ===== PERJALANAN KAMI ===== --}}
    <div class="row g-5 mb-5">
        <div class="col-lg-5">
            <div class="divider mb-3"></div>
            <h2 class="section-title mb-4">Perjalanan Kami</h2>
            <div class="timeline">
                <div class="timeline-item">
                    <div class="timeline-dot"></div>
                    <div class="timeline-tahun">2020</div>
                    <div class="timeline-judul">TokoKita Berdiri</div>
                    <p class="timeline-desc">Dimulai dari garasi kecil di Surabaya dengan 20 produk pertama.</p>
                </div>
                <div class="timeline-item">
                    <div class="timeline-dot"></div>
                    <div class="timeline-tahun">2021</div>
                    <div class="timeline-judul">1.000 Pelanggan Pertama</div>
                    <p class="timeline-desc">Mencapai 1.000 pelanggan dan mulai ekspansi ke produk bawahan & aksesoris.</p>
                </div>
                <div class="timeline-item">
                    <div class="timeline-dot"></div>
                    <div class="timeline-tahun">2022</div>
                    <div class="timeline-judul">Ekspansi Nasional</div>
                    <p class="timeline-desc">Pengiriman ke 34 provinsi Indonesia, produk mencapai 200 SKU.</p>
                </div>
                <div class="timeline-item">
                    <div class="timeline-dot"></div>
                    <div class="timeline-tahun">2024</div>
                    <div class="timeline-judul">10.000 Pelanggan</div>
                    <p class="timeline-desc">Milestone 10 ribu pelanggan aktif dengan rating kepuasan 4.9/5.</p>
                </div>
            </div>
        </div>

        {{-- Tim --}}
        <div class="col-lg-7">
            <div class="divider mb-3"></div>
            <h2 class="section-title mb-4">Tim Kami</h2>
            <div class="row g-3">
                @foreach($tim as $anggota)
                <div class="col-sm-4">
                    <div class="tim-card">
                        <img src="{{ $anggota['foto'] }}" alt="{{ $anggota['nama'] }}" class="tim-foto">
                        <div class="tim-nama">{{ $anggota['nama'] }}</div>
                        <div class="tim-jabatan">{{ $anggota['jabatan'] }}</div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- ===== CTA SECTION ===== --}}
    <div class="cta-section">
        <h2 class="cta-title">Siap Mulai Belanja?</h2>
        <p class="cta-desc">Bergabung dengan 10.000+ pelanggan yang sudah merasakan kemudahan berbelanja di TokoKita</p>
        <div class="d-flex justify-content-center flex-wrap gap-3">
            <a href="{{ route('produk.index') }}" class="btn btn-primary px-4">
                <i class="bi bi-grid me-2"></i>Lihat Produk
            </a>
            <a href="{{ route('keranjang.index') }}" class="btn btn-outline-light px-4">
                <i class="bi bi-cart3 me-2"></i>Keranjangku
            </a>
        </div>
    </div>

</div>
@endsection
