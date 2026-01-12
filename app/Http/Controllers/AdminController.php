<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Order; 
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class AdminController extends Controller
{
    /**
     * DASHBOARD: Menampilkan Statistik & Ringkasan Data
     */
    public function dashboard()
    {
        $userId = Auth::id();

        // 1. Hitung Statistik Riil
        // Total Penjualan: Sum total_amount dari order yang sudah 'Selesai'
        $totalSalesAmount = Order::where('status', 'Selesai')->sum('total_amount');
        
        // Pesanan Tertunda: Order yang statusnya masih 'Diproses'
        $pendingOrdersCount = Order::where('status', 'Diproses')->count();
        
        // Produk Aktif: Total produk milik penjual yang sedang login
        $activeProductsCount = Product::where('user_id', $userId)->count();
        
        // Pendapatan Bersih: Total penjualan dikurangi biaya platform (contoh 10%)
        $netIncome = $totalSalesAmount * 0.9;

        // 2. Data Terbaru untuk Dashboard
        $transaksiTerbaru = Order::with('user')->latest()->take(5)->get();
        $produkTerbaru = Product::where('user_id', $userId)->latest()->take(5)->get();

        return view('admin.dashboard', compact(
            'totalSalesAmount', 
            'pendingOrdersCount', 
            'activeProductsCount', 
            'netIncome', 
            'transaksiTerbaru', 
            'produkTerbaru'
        ));
    }

    /**
     * TRANSAKSI: Kelola Pesanan Masuk
     */
    public function transaksi() 
    { 
        // Mengambil semua transaksi dengan pagination agar tidak berat
        $transaksi = Order::with('user')->latest()->paginate(10);
        return view('admin.transaksi', compact('transaksi')); 
    }

    /**
     * AKSI TRANSAKSI: Update Status Pesanan
     */
    public function updateStatus(Request $request, $id)
    {
        $order = Order::findOrFail($id);
        
        $request->validate([
            'status' => 'required|in:Diproses,Dikirim,Selesai,Dibatalkan'
        ]);

        $order->update(['status' => $request->status]);

        return redirect()->back()->with('success', "Status Pesanan #{$id} berhasil diubah menjadi {$request->status}!");
    }

    /**
     * AKSI TRANSAKSI: Hapus Riwayat Transaksi
     */
    public function destroyOrder($id)
    {
        $order = Order::findOrFail($id);
        $order->delete();

        return redirect()->back()->with('success', 'Data riwayat transaksi berhasil dihapus.');
    }

    /**
     * KELOLA PRODUK: CRUD Produk Penjual
     */
    public function indexProduct(Request $request)
    {
        $query = Product::where('user_id', Auth::id());
        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }
        $products = $query->latest()->paginate(10);
        return view('admin.kelola-produk', compact('products'));
    }

    public function createProduct()
    {
        return view('admin.tambah-produk');
    }

    public function storeProduct(Request $request)
    {
        $request->validate([
            'name'        => 'required|string|max:255',
            'category'    => 'required',
            'price'       => 'required|numeric',
            'stock'       => 'required|integer|min:1',
            'description' => 'required',
            'images'      => 'required|array|min:1|max:4',
            'images.*'    => 'image|mimes:jpeg,png,jpg,webp|max:2048'
        ]);

        $paths = [];
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $file) {
                $paths[] = $file->store('products', 'public');
            }
        }

        Product::create([
            'user_id'     => Auth::id(),
            'name'        => $request->name,
            'category'    => $request->category,
            'price'       => $request->price,
            'stock'       => $request->stock,
            'description' => $request->description,
            'images'      => $paths,
            'status'      => 'aktif'
        ]);

        return redirect()->route('admin.produk.index')->with('success', 'Produk berhasil diterbitkan!');
    }

    public function editProduct($id)
    {
        $product = Product::where('user_id', Auth::id())->findOrFail($id);
        return view('admin.edit-produk', compact('product'));
    }

    public function updateProduct(Request $request, $id)
    {
        $product = Product::where('user_id', Auth::id())->findOrFail($id);

        $request->validate([
            'name'        => 'required|string|max:255',
            'category'    => 'required',
            'price'       => 'required|numeric',
            'stock'       => 'required|integer|min:0',
            'description' => 'required',
            'images.*'    => 'image|mimes:jpeg,png,jpg,webp|max:2048'
        ]);

        $data = $request->only(['name', 'category', 'price', 'description', 'stock']);

        if ($request->hasFile('images')) {
            if (is_array($product->images)) {
                foreach ($product->images as $oldPath) {
                    Storage::disk('public')->delete($oldPath);
                }
            }
            $paths = [];
            foreach ($request->file('images') as $file) {
                $paths[] = $file->store('products', 'public');
            }
            $data['images'] = $paths;
        }

        $product->update($data);
        return redirect()->route('admin.produk.index')->with('success', 'Produk berhasil diperbarui!');
    }

    public function destroyProduct($id)
    {
        $product = Product::where('user_id', Auth::id())->findOrFail($id);
        if (is_array($product->images)) {
            foreach ($product->images as $path) {
                Storage::disk('public')->delete($path);
            }
        }
        $product->delete();
        return redirect()->back()->with('success', 'Produk telah dihapus.');
    }

    /**
     * LAIN-LAIN
     */
    public function showProductDetail($id)
    {
        $product = Product::with('user')->findOrFail($id);
        return view('pembeli.detail', compact('product'));
    }

    public function chat() { return view('admin.chat'); }
}