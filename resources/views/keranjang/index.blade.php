@extends('layouts.app')

@section('title', 'Keranjang Belanja')

@section('styles')
<style>
    .page-header {
        background: linear-gradient(135deg, #eff6ff 0%, #dbeafe 100%);
        padding: 40px 0;
        margin-bottom: 40px;
    }

    .keranjang-card {
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        overflow: hidden;
    }

    .keranjang-item {
        padding: 20px;
        border-bottom: 1px solid #f1f5f9;
        transition: background 0.2s;
    }
    .keranjang-item:last-child { border-bottom: none; }
    .keranjang-item:hover { background: #fafafa; }

    .item-img {
        width: 85px;
        height: 85px;
        object-fit: cover;
        border-radius: 12px;
        border: 1px solid #e2e8f0;
    }

    .item-nama { font-weight: 700; font-size: 0.95rem; color: #1e293b; margin-bottom: 4px; }
    .item-info { font-size: 0.8rem; color: #94a3b8; }
    .item-harga { font-weight: 700; color: #2563EB; font-size: 1rem; }
    .item-subtotal { font-weight: 800; color: #1e293b; font-size: 1.05rem; }

    .qty-control {
        display: inline-flex;
        align-items: center;
        border: 1.5px solid #e2e8f0;
        border-radius: 10px;
        overflow: hidden;
    }
    .qty-btn {
        border: none;
        background: #f8fafc;
        padding: 6px 14px;
        font-weight: 700;
        color: #64748b;
        cursor: pointer;
        transition: background 0.2s;
        font-size: 0.9rem;
    }
    .qty-btn:hover { background: #e2e8f0; }
    .qty-num {
        padding: 6px 14px;
        font-weight: 700;
        font-size: 0.9rem;
        min-width: 40px;
        text-align: center;
        color: #1e293b;
    }

    .btn-hapus {
        border: none;
        background: none;
        color: #ef4444;
        font-size: 1rem;
        cursor: pointer;
        padding: 6px 10px;
        border-radius: 8px;
        transition: background 0.2s;
    }
    .btn-hapus:hover { background: #fff1f2; }

    /* Ringkasan belanja */
    .ringkasan-card {
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 24px;
        position: sticky;
        top: 90px;
    }
    .ringkasan-title { font-weight: 800; font-size: 1.1rem; color: #1e293b; margin-bottom: 20px; }
    .ringkasan-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 8px 0;
        font-size: 0.9rem;
        color: #64748b;
        border-bottom: 1px solid #f1f5f9;
    }
    .ringkasan-row:last-of-type { border-bottom: none; }
    .ringkasan-total {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 14px 0 0;
        font-weight: 800;
        font-size: 1.1rem;
        color: #1e293b;
        border-top: 2px solid #e2e8f0;
        margin-top: 6px;
    }
    .total-harga { color: #2563EB; font-size: 1.3rem; }

    .kupon-input {
        border: 1.5px solid #e2e8f0;
        border-radius: 10px;
        padding: 10px 14px;
        font-size: 0.88rem;
        width: 100%;
        outline: none;
        transition: border-color 0.2s;
    }
    .kupon-input:focus { border-color: #2563EB; }

    .btn-checkout {
        background: #2563EB;
        color: #fff;
        border: none;
        border-radius: 12px;
        padding: 14px;
        font-weight: 700;
        font-size: 0.95rem;
        width: 100%;
        cursor: pointer;
        transition: all 0.2s;
        margin-top: 16px;
    }
    .btn-checkout:hover { background: #1d4ed8; transform: translateY(-1px); box-shadow: 0 6px 16px rgba(37,99,235,0.3); }

    .keamanan-info {
        display: flex;
        align-items: center;
        gap: 6px;
        font-size: 0.78rem;
        color: #94a3b8;
        justify-content: center;
        margin-top: 12px;
    }
</style>
@endsection

@section('content')

<div class="page-header">
    <div class="container">
        <nav aria-label="breadcrumb" class="mb-2">
            <ol class="breadcrumb" style="font-size: 0.82rem;">
                <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-decoration-none" style="color:#2563EB">Beranda</a></li>
                <li class="breadcrumb-item active">Keranjang</li>
            </ol>
        </nav>
        <h1 style="font-size: 2rem; font-weight: 800; color: #1e293b;">
            <i class="bi bi-cart3 me-2" style="color:#2563EB"></i>Keranjang Belanja
        </h1>
        <p style="color: #64748b; margin: 0;">{{ count($keranjang) }} item dalam keranjangmu</p>
    </div>
</div>

<div class="container pb-5">
    <div class="row g-4">

        {{-- ===== DAFTAR ITEM ===== --}}
        <div class="col-lg-8">
            <div class="keranjang-card">
                @foreach($keranjang as $item)
                <div class="keranjang-item" id="item-{{ $item['id'] }}">
                    <div class="d-flex align-items-start gap-3">

                        {{-- Gambar --}}
                        <img src="{{ $item['gambar'] }}" alt="{{ $item['nama'] }}" class="item-img flex-shrink-0">

                        {{-- Info produk --}}
                        <div class="flex-grow-1">
                            <div class="item-nama">{{ $item['nama'] }}</div>
                            <div class="item-info mb-2">
                                <span class="me-3"><i class="bi bi-rulers me-1"></i>Ukuran: {{ $item['ukuran'] }}</span>
                                <span class="item-harga">Rp {{ number_format($item['harga'], 0, ',', '.') }}</span>
                            </div>

                            {{-- Kontrol qty & hapus --}}
                            <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
                                <div class="qty-control">
                                    <button class="qty-btn" onclick="ubahQty({{ $item['id'] }}, -1)">−</button>
                                    <span class="qty-num" id="qty-{{ $item['id'] }}">{{ $item['qty'] }}</span>
                                    <button class="qty-btn" onclick="ubahQty({{ $item['id'] }}, 1)">+</button>
                                </div>
                                <div class="d-flex align-items-center gap-3">
                                    <span class="item-subtotal" id="sub-{{ $item['id'] }}">
                                        Rp {{ number_format($item['harga'] * $item['qty'], 0, ',', '.') }}
                                    </span>
                                    <button class="btn-hapus" onclick="hapusItem({{ $item['id'] }}, this)" title="Hapus">
                                        <i class="bi bi-trash3"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>

            {{-- Tombol kembali belanja --}}
            <a href="{{ route('produk.index') }}" class="btn btn-outline-primary mt-3">
                <i class="bi bi-arrow-left me-2"></i>Lanjut Belanja
            </a>
        </div>

        {{-- ===== RINGKASAN PEMBAYARAN ===== --}}
        <div class="col-lg-4">
            <div class="ringkasan-card">
                <div class="ringkasan-title"><i class="bi bi-receipt me-2" style="color:#2563EB"></i>Ringkasan Belanja</div>

                <div class="ringkasan-row">
                    <span>Subtotal ({{ count($keranjang) }} item)</span>
                    <span id="subtotal-display">Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
                </div>
                <div class="ringkasan-row">
                    <span>Ongkos Kirim</span>
                    <span>Rp {{ number_format($ongkir, 0, ',', '.') }}</span>
                </div>
                <div class="ringkasan-row">
                    <span>Diskon Kupon</span>
                    <span class="text-success" id="diskon-display">Rp 0</span>
                </div>
                <div class="ringkasan-total">
                    <span>Total Bayar</span>
                    <span class="total-harga" id="total-display">Rp {{ number_format($total, 0, ',', '.') }}</span>
                </div>

                {{-- Input kupon --}}
                <div class="mt-4 mb-2">
                    <label style="font-size: 0.85rem; font-weight: 600; color: #1e293b; display: block; margin-bottom: 8px;">
                        <i class="bi bi-tag me-1"></i>Kode Kupon
                    </label>
                    <div class="d-flex gap-2">
                        <input type="text" class="kupon-input" placeholder="Masukkan kode kupon" id="kupon-input">
                        <button onclick="pakaiKupon()" class="btn btn-outline-primary btn-sm px-3" style="white-space: nowrap;">Pakai</button>
                    </div>
                    <div id="kupon-msg" style="font-size: 0.78rem; margin-top: 6px;"></div>
                </div>

                <button class="btn-checkout" onclick="alert('Fitur checkout segera hadir! Terima kasih telah berbelanja.')">
                    <i class="bi bi-lock-fill me-2"></i>Lanjut ke Pembayaran
                </button>

                <div class="keamanan-info">
                    <i class="bi bi-shield-check-fill text-success"></i>
                    Transaksi aman & terenkripsi
                </div>

                {{-- Metode pembayaran --}}
                <div class="mt-3 text-center">
                    <p style="font-size: 0.75rem; color: #94a3b8; margin-bottom: 8px;">Metode Pembayaran</p>
                    <div class="d-flex justify-content-center gap-2 flex-wrap">
                        @foreach(['BCA', 'BNI', 'Mandiri', 'GoPay', 'OVO'] as $bank)
                        <span style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 6px; padding: 4px 10px; font-size: 0.72rem; font-weight: 700; color: #64748b;">{{ $bank }}</span>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection

@section('scripts')
<script>
    // Data harga item (dari PHP)
    const hargaItem = {
        @foreach($keranjang as $item)
        {{ $item['id'] }}: {{ $item['harga'] }},
        @endforeach
    };
    const qtyItem = {
        @foreach($keranjang as $item)
        {{ $item['id'] }}: {{ $item['qty'] }},
        @endforeach
    };
    const ongkir = {{ $ongkir }};

    function formatRupiah(angka) {
        return 'Rp ' + angka.toLocaleString('id-ID');
    }

    function hitungTotal() {
        let subtotal = 0;
        for (let id in qtyItem) {
            if (qtyItem[id] > 0) {
                subtotal += hargaItem[id] * qtyItem[id];
            }
        }
        document.getElementById('subtotal-display').textContent = formatRupiah(subtotal);
        document.getElementById('total-display').textContent = formatRupiah(subtotal + ongkir);
    }

    function ubahQty(id, delta) {
        const currentQty = qtyItem[id] || 0;
        const newQty = Math.max(1, currentQty + delta);
        qtyItem[id] = newQty;
        document.getElementById('qty-' + id).textContent = newQty;
        document.getElementById('sub-' + id).textContent = formatRupiah(hargaItem[id] * newQty);
        hitungTotal();
    }

    function hapusItem(id, btn) {
        const itemEl = document.getElementById('item-' + id);
        itemEl.style.opacity = '0';
        itemEl.style.transform = 'translateX(-20px)';
        itemEl.style.transition = 'all 0.3s';
        setTimeout(() => {
            itemEl.remove();
            delete qtyItem[id];
            hitungTotal();
        }, 300);
    }

    function pakaiKupon() {
        const kode = document.getElementById('kupon-input').value.trim().toUpperCase();
        const msg = document.getElementById('kupon-msg');
        if (kode === 'GRATISONGKIR') {
            msg.textContent = '✅ Kupon berhasil! Ongkir gratis.';
            msg.style.color = '#16a34a';
        } else if (kode === '') {
            msg.textContent = '⚠️ Masukkan kode kupon terlebih dahulu.';
            msg.style.color = '#ea580c';
        } else {
            msg.textContent = '❌ Kode kupon tidak valid atau sudah kadaluarsa.';
            msg.style.color = '#ef4444';
        }
    }
</script>
@endsection
