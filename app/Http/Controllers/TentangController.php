<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TentangController extends Controller
{
    /**
     * Menampilkan halaman tentang toko
     */
    public function index()
    {
        $tim = [
            ['nama' => 'Budi Santoso', 'jabatan' => 'Founder & CEO', 'foto' => 'https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?w=200&h=200&fit=crop&crop=face'],
            ['nama' => 'Sari Dewi', 'jabatan' => 'Head of Product', 'foto' => 'https://images.unsplash.com/photo-1438761681033-6461ffad8d80?w=200&h=200&fit=crop&crop=face'],
            ['nama' => 'Andi Pratama', 'jabatan' => 'Marketing Lead', 'foto' => 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=200&h=200&fit=crop&crop=face'],
        ];

        $keunggulan = [
            ['ikon' => 'bi-shield-check', 'judul' => 'Produk 100% Original', 'deskripsi' => 'Semua produk kami bergaransi keaslian dan kualitas terbaik'],
            ['ikon' => 'bi-truck', 'judul' => 'Pengiriman Cepat', 'deskripsi' => 'Kami bekerja sama dengan ekspedisi terpercaya untuk pengiriman ke seluruh Indonesia'],
            ['ikon' => 'bi-headset', 'judul' => 'CS 24 Jam', 'deskripsi' => 'Tim customer service kami siap membantu kamu kapan saja'],
            ['ikon' => 'bi-arrow-return-left', 'judul' => 'Retur Mudah', 'deskripsi' => 'Tidak puas? Kembalikan dalam 7 hari, kami jamin proses mudah'],
        ];

        return view('tentang.index', compact('tim', 'keunggulan'));
    }
}
