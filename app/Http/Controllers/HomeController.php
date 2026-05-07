<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Menampilkan halaman beranda toko
     */
    public function index()
    {
        // Produk unggulan untuk ditampilkan di beranda
        $produkUnggulan = [
            ['id' => 1, 'nama' => 'Kemeja Polos Premium', 'harga' => 85000, 'gambar' => 'https://images.unsplash.com/photo-1596755094514-f87e34085b2c?w=400&h=400&fit=crop', 'badge' => 'Terlaris'],
            ['id' => 2, 'nama' => 'Celana Chino Slim', 'harga' => 120000, 'gambar' => 'https://images.unsplash.com/photo-1624378439575-d8705ad7ae80?w=400&h=400&fit=crop', 'badge' => 'Baru'],
            ['id' => 3, 'nama' => 'Sepatu Casual Pria', 'harga' => 250000, 'gambar' => 'https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=400&h=400&fit=crop', 'badge' => 'Hot'],
            ['id' => 6, 'nama' => 'Jaket Hoodie Fleece', 'harga' => 195000, 'gambar' => 'https://images.unsplash.com/photo-1556821840-3a63f15732ce?w=400&h=400&fit=crop', 'badge' => 'Diskon'],
        ];

        // Statistik untuk banner
        $stats = [
            ['angka' => '500+', 'label' => 'Produk'],
            ['angka' => '10rb+', 'label' => 'Pelanggan'],
            ['angka' => '4.9', 'label' => 'Rating'],
            ['angka' => '100%', 'label' => 'Original'],
        ];

        return view('home.index', compact('produkUnggulan', 'stats'));
    }
}
