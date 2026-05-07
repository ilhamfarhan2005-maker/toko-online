<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProdukController extends Controller
{
    /**
     * Data produk statis (pengganti database)
     */
    private function getAllProduk()
    {
        return [
            [
                'id' => 1,
                'nama' => 'Kemeja Polos Premium',
                'harga' => 85000,
                'harga_asli' => 110000,
                'gambar' => 'https://images.unsplash.com/photo-1596755094514-f87e34085b2c?w=400&h=400&fit=crop',
                'kategori' => 'Atasan',
                'stok' => 25,
                'rating' => 4.8,
                'terjual' => 142,
                'deskripsi' => 'Kemeja polos bahan katun combed 30s yang lembut dan adem. Cocok untuk aktivitas sehari-hari maupun formal santai. Tersedia dalam berbagai pilihan warna.',
                'fitur' => ['Bahan katun 100%', 'Tidak mudah kusut', 'Tersedia S, M, L, XL', 'Bisa dicuci mesin'],
            ],
            [
                'id' => 2,
                'nama' => 'Celana Chino Slim Fit',
                'harga' => 120000,
                'harga_asli' => 120000,
                'gambar' => 'https://images.unsplash.com/photo-1624378439575-d8705ad7ae80?w=400&h=400&fit=crop',
                'kategori' => 'Bawahan',
                'stok' => 18,
                'rating' => 4.7,
                'terjual' => 98,
                'deskripsi' => 'Celana chino slim fit dengan bahan twill berkualitas tinggi. Desain modern yang bisa dipadukan dengan berbagai jenis atasan.',
                'fitur' => ['Bahan twill premium', 'Slim fit modern', 'Ada kantong belakang', 'Tersedia 6 warna'],
            ],
            [
                'id' => 3,
                'nama' => 'Sepatu Casual Pria',
                'harga' => 250000,
                'harga_asli' => 320000,
                'gambar' => 'https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=400&h=400&fit=crop',
                'kategori' => 'Sepatu',
                'stok' => 10,
                'rating' => 4.9,
                'terjual' => 215,
                'deskripsi' => 'Sepatu casual pria dengan sol karet anti-slip. Ringan dan nyaman untuk dipakai sepanjang hari. Desain minimalis yang cocok untuk berbagai outfit.',
                'fitur' => ['Sol karet anti-slip', 'Bahan canvas tebal', 'Ringan hanya 300gr', 'Tersedia size 39-44'],
            ],
            [
                'id' => 4,
                'nama' => 'Tas Ransel Anti Air',
                'harga' => 175000,
                'harga_asli' => 175000,
                'gambar' => 'https://images.unsplash.com/photo-1553062407-98eeb64c6a62?w=400&h=400&fit=crop',
                'kategori' => 'Tas',
                'stok' => 30,
                'rating' => 4.6,
                'terjual' => 87,
                'deskripsi' => 'Tas ransel kapasitas 30L dengan bahan nilon anti air. Dilengkapi kompartemen laptop 15 inch dan banyak kantong organizer.',
                'fitur' => ['Kapasitas 30 Liter', 'Slot laptop 15"', 'Anti air', 'USB charging port'],
            ],
            [
                'id' => 5,
                'nama' => 'Topi Baseball Adjustable',
                'harga' => 55000,
                'harga_asli' => 75000,
                'gambar' => 'https://images.unsplash.com/photo-1588850561407-ed78c282e89b?w=400&h=400&fit=crop',
                'kategori' => 'Aksesoris',
                'stok' => 50,
                'rating' => 4.5,
                'terjual' => 63,
                'deskripsi' => 'Topi baseball bahan twill dengan bordir logo minimalis. Tali adjustable di bagian belakang sehingga bisa menyesuaikan ukuran kepala.',
                'fitur' => ['Bahan twill premium', 'Adjustable strap', 'Bordir rapi', 'Unisex'],
            ],
            [
                'id' => 6,
                'nama' => 'Jaket Hoodie Fleece',
                'harga' => 195000,
                'harga_asli' => 245000,
                'gambar' => 'https://images.unsplash.com/photo-1556821840-3a63f15732ce?w=400&h=400&fit=crop',
                'kategori' => 'Atasan',
                'stok' => 15,
                'rating' => 4.8,
                'terjual' => 176,
                'deskripsi' => 'Jaket hoodie berbahan fleece tebal yang hangat dan nyaman. Desain oversized modern dengan kantong depan dan tali hoodie.',
                'fitur' => ['Bahan fleece 320gsm', 'Desain oversized', 'Kantong kangguru', 'Tersedia S-XXL'],
            ],
            [
                'id' => 7,
                'nama' => 'Kaos Oversize Unisex',
                'harga' => 75000,
                'harga_asli' => 75000,
                'gambar' => 'https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?w=400&h=400&fit=crop',
                'kategori' => 'Atasan',
                'stok' => 40,
                'rating' => 4.7,
                'terjual' => 203,
                'deskripsi' => 'Kaos oversize unisex bahan cotton combed 30s. Potongan boxy yang kekinian dan nyaman dipakai untuk berbagai kesempatan.',
                'fitur' => ['Cotton combed 30s', 'Potongan oversize boxy', 'Unisex fit', 'Tersedia 10 warna'],
            ],
            [
                'id' => 8,
                'nama' => 'Sandal Slide Premium',
                'harga' => 95000,
                'harga_asli' => 125000,
                'gambar' => 'https://images.unsplash.com/photo-1603487742131-4160ec999306?w=400&h=400&fit=crop',
                'kategori' => 'Sepatu',
                'stok' => 22,
                'rating' => 4.6,
                'terjual' => 134,
                'deskripsi' => 'Sandal slide premium dengan sol EVA yang empuk dan tahan lama. Nyaman dipakai seharian dengan desain yang stylish.',
                'fitur' => ['Sol EVA empuk', 'Tali adjustable', 'Anti slip', 'Tersedia size 37-44'],
            ],
        ];
    }

    /**
     * Menampilkan daftar semua produk
     */
    public function index(Request $request)
    {
        $produkList = $this->getAllProduk();
        $kategoriList = array_unique(array_column($produkList, 'kategori'));

        // Filter berdasarkan kategori jika ada parameter
        $kategoriAktif = $request->query('kategori', 'Semua');
        if ($kategoriAktif !== 'Semua') {
            $produkList = array_filter($produkList, fn($p) => $p['kategori'] === $kategoriAktif);
        }

        return view('produk.index', compact('produkList', 'kategoriList', 'kategoriAktif'));
    }

    /**
     * Menampilkan detail produk berdasarkan ID
     */
    public function show($id)
    {
        $semuaProduk = $this->getAllProduk();

        // Cari produk berdasarkan ID
        $produk = collect($semuaProduk)->firstWhere('id', (int)$id);

        // Jika produk tidak ditemukan, redirect ke daftar produk
        if (!$produk) {
            return redirect()->route('produk.index')->with('error', 'Produk tidak ditemukan.');
        }

        // Produk terkait (kategori sama, bukan produk yang sama)
        $produkTerkait = collect($semuaProduk)
            ->filter(fn($p) => $p['kategori'] === $produk['kategori'] && $p['id'] !== $produk['id'])
            ->take(3)
            ->values()
            ->toArray();

        return view('produk.show', compact('produk', 'produkTerkait'));
    }
}
