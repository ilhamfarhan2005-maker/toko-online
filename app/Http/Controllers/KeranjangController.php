<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class KeranjangController extends Controller
{
    /**
     * Menampilkan halaman keranjang belanja
     */
    public function index()
    {
        // Data keranjang statis (simulasi item yang sudah ditambahkan)
        $keranjang = [
            [
                'id' => 1,
                'nama' => 'Kemeja Polos Premium',
                'harga' => 85000,
                'qty' => 2,
                'ukuran' => 'M',
                'gambar' => 'https://images.unsplash.com/photo-1596755094514-f87e34085b2c?w=100&h=100&fit=crop',
            ],
            [
                'id' => 6,
                'nama' => 'Jaket Hoodie Fleece',
                'harga' => 195000,
                'qty' => 1,
                'ukuran' => 'L',
                'gambar' => 'https://images.unsplash.com/photo-1556821840-3a63f15732ce?w=100&h=100&fit=crop',
            ],
            [
                'id' => 5,
                'nama' => 'Topi Baseball Adjustable',
                'harga' => 55000,
                'qty' => 1,
                'ukuran' => 'Free Size',
                'gambar' => 'https://images.unsplash.com/photo-1588850561407-ed78c282e89b?w=100&h=100&fit=crop',
            ],
        ];

        // Hitung total harga
        $subtotal = array_sum(array_map(fn($item) => $item['harga'] * $item['qty'], $keranjang));
        $ongkir = 15000;
        $total = $subtotal + $ongkir;

        return view('keranjang.index', compact('keranjang', 'subtotal', 'ongkir', 'total'));
    }
}
