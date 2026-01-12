<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    // Melihat daftar pesanan user yang sedang login
    public function index(Request $request)
    {
        $orders = Order::where('user_id', $request->user()->id)
                       ->with('user')
                       ->latest()
                       ->get();

        return response()->json([
            'success' => true,
            'data' => $orders
        ]);
    }

    // Mengubah status pesanan (API khusus Penjual)
    public function updateStatus(Request $request, $id)
    {
        $order = Order::find($id);
        
        if(!$order) return response()->json(['message' => 'Pesanan tidak ditemukan'], 404);

        $request->validate(['status' => 'required|in:Diproses,Dikirim,Selesai,Dibatalkan']);
        
        $order->update(['status' => $request->status]);

        return response()->json([
            'success' => true,
            'message' => 'Status berhasil diperbarui',
            'data' => $order
        ]);
    }
}