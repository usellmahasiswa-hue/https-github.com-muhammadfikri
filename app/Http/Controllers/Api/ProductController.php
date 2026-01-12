<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    /**
     * 1. GET ALL PRODUCTS
     * Digunakan untuk etalase produk di aplikasi mobile.
     */
    public function index()
    {
        $products = Product::where('status', 'aktif')->latest()->get();
        
        return response()->json([
            'status' => 'success',
            'message' => 'Data produk berhasil diambil',
            'data' => $products
        ], 200);
    }

    /**
     * 2. DASHBOARD STATS
     * Mengambil angka statistik untuk tampilan dashboard mobile penjual.
     */
    public function getDashboardStats()
    {
        $totalSales = Order::where('status', 'Selesai')->sum('total_amount');
        $pendingOrders = Order::where('status', 'Diproses')->count();
        $activeProducts = Product::count();

        return response()->json([
            'status' => 'success',
            'data' => [
                'total_sales_raw' => $totalSales,
                'total_sales_formatted' => 'Rp ' . number_format($totalSales, 0, ',', '.'),
                'pending_orders' => $pendingOrders,
                'active_products' => $activeProducts,
                'net_income' => $totalSales * 0.9 // Potongan admin 10%
            ]
        ]);
    }

    /**
     * 3. STORE PRODUCT
     * Menambah produk baru via API.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'price' => 'required|numeric',
            'stock' => 'required|integer',
            'description' => 'required',
            'images.*' => 'image|mimes:jpeg,png,jpg|max:2048'
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => 'error', 'errors' => $validator->errors()], 422);
        }

        $paths = [];
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $file) {
                $paths[] = $file->store('products', 'public');
            }
        }

        $product = Product::create([
            'user_id' => $request->user_id, // Sesuaikan dengan sistem auth Anda
            'name' => $request->name,
            'price' => $request->price,
            'stock' => $request->stock,
            'description' => $request->description,
            'images' => $paths,
            'status' => 'aktif'
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Produk berhasil dibuat',
            'data' => $product
        ], 201);
    }

    /**
     * 4. SHOW DETAIL
     */
    public function show($id)
    {
        $product = Product::find($id);

        if (!$product) {
            return response()->json(['status' => 'error', 'message' => 'Produk tidak ditemukan'], 404);
        }

        return response()->json(['status' => 'success', 'data' => $product], 200);
    }

    /**
     * 5. UPDATE PRODUCT
     */
    public function update(Request $request, $id)
    {
        $product = Product::find($id);
        if (!$product) return response()->json(['message' => 'Data tidak ada'], 404);

        $product->update($request->only(['name', 'price', 'stock', 'description']));

        return response()->json([
            'status' => 'success',
            'message' => 'Produk berhasil diperbarui',
            'data' => $product
        ]);
    }

    /**
     * 6. DELETE PRODUCT
     */
    public function destroy($id)
    {
        $product = Product::find($id);
        if (!$product) return response()->json(['message' => 'Data tidak ada'], 404);

        // Hapus Gambar
        if (is_array($product->images)) {
            foreach ($product->images as $img) {
                Storage::disk('public')->delete($img);
            }
        }

        $product->delete();
        return response()->json(['status' => 'success', 'message' => 'Produk dihapus']);
    }
}