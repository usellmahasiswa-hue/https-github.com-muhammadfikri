<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    /**
     * INDEX: Menampilkan Dashboard Utama Pembeli.
     * Mengambil semua produk dari semua penjual dengan fitur pencarian dan filter.
     */
    public function index(Request $request)
    {
        /** * 1. Inisialisasi Query dengan Eager Loading 'user'.
         * Menggunakan with('user') mencegah masalah N+1 Query (performa lebih cepat).
         */
        $query = Product::with('user');

        // 2. Logika Pencarian Produk (Nama, Deskripsi, atau Kategori)
        if ($request->filled('search')) {
            $searchTerm = $request->search;
            $query->where(function($q) use ($searchTerm) {
                $q->where('name', 'like', '%' . $searchTerm . '%')
                  ->orWhere('description', 'like', '%' . $searchTerm . '%')
                  ->orWhere('category', 'like', '%' . $searchTerm . '%');
            });
        }

        // 3. Logika Filter Berdasarkan Kategori
        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        /** * 4. Ambil Data Produk.
         * latest() : Barang yang baru di-upload admin muncul paling atas.
         */
        $products = $query->latest()->get();

        // 5. Ambil daftar kategori unik untuk dropdown filter di dashboard
        $categories = Product::select('category')
            ->whereNotNull('category')
            ->distinct()
            ->pluck('category');

        // 6. Kirim data ke view dashboard pembeli
        return view('pembeli.dashboard', compact('products', 'categories'));
    }

    /**
     * SHOW: Menampilkan Detail Produk Spesifik.
     * Fungsi ini yang dipanggil saat pembeli mengklik tombol 'Detail' atau gambar produk.
     */
    public function show($id)
    {
        /** * PENTING: with('user') adalah kunci utama agar data penjual "terbawa".
         * findOrFail($id) akan melempar error 404 jika ID produk tidak ditemukan.
         */
        $product = Product::with('user')->findOrFail($id);
        
        /**
         * Pastikan relasi user tidak null. 
         * Jika di database user_id produk kosong, kode ini tetap aman.
         */
        return view('pembeli.detail', compact('product'));
    }
}


