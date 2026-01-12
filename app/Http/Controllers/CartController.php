<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class CartController extends Controller
{
    // 1. Tampilkan Keranjang
    public function index()
    {
        $cartItems = session()->get('cart', []);
        $subtotal = 0;
        foreach ($cartItems as $item) {
            $subtotal += $item['price'] * $item['quantity'];
        }
        $shipping = $subtotal > 0 ? 15000 : 0;
        $total = $subtotal + $shipping;

        return view('pembeli.cart', compact('cartItems', 'subtotal', 'shipping', 'total'));
    }

    // 2. Tambah Produk ke Keranjang
    public function addToCart(Request $request)
    {
        $product = Product::with('user')->findOrFail($request->product_id);
        $cart = session()->get('cart', []);

        if(isset($cart[$product->id])) {
            $cart[$product->id]['quantity'] += $request->quantity;
        } else {
            $cart[$product->id] = [
                "name"     => $product->name,
                "quantity" => $request->quantity,
                "price"    => $product->price,
                "image"    => $product->images[0] ?? null,
                "seller"   => $product->user->name ?? 'Penjual'
            ];
        }

        session()->put('cart', $cart);
        return redirect()->route('pembeli.checkout')->with('success', 'Produk berhasil ditambahkan!');
    }

    // 3. Halaman Pilih Pembayaran
    public function payment()
    {
        $cart = session()->get('cart', []);
        if(empty($cart)) return redirect()->route('pembeli.dashboard');

        $subtotal = 0;
        foreach ($cart as $item) { $subtotal += $item['price'] * $item['quantity']; }
        
        $discount = ($subtotal > 500000) ? ($subtotal * 0.05) : 0;
        $shipping = 15000;
        $total = ($subtotal + $shipping) - $discount;

        return view('pembeli.payment', compact('cart', 'total', 'discount', 'subtotal', 'shipping'));
    }

    // 4. Proses Checkout (Simpan ke DB)
    public function processOrder(Request $request)
    {
        $request->validate([
            'total' => 'required',
            'bank_name' => 'required',
        ]);

        $order = Order::create([
            'user_id'        => Auth::id(),
            'total_amount'   => (int) $request->total,
            'payment_method' => 'VA ' . $request->bank_name,
            'status'         => 'Menunggu Pembayaran'
        ]);

        $deadline = Carbon::now()->addHours(24);
        
        session()->put('payment_info', [
            'order_id'    => $order->id,
            'bank'        => $request->bank_name,
            'va_number'   => '8801' . rand(1000000000, 9999999999),
            'total'       => $request->total,
            'deadline_js' => $deadline->toIso8601String()
        ]);

        session()->forget('cart');
        return redirect()->route('pembeli.success');
    }

    // 5. Halaman VA / Sukses Checkout
    public function success()
    {
        $payment = session()->get('payment_info');
        if (!$payment) return redirect()->route('pembeli.orderStatus');
        return view('pembeli.success', compact('payment'));
    }

    // 6. Halaman Riwayat / Status Pesanan
    public function orderStatus()
    {
        $orders = Order::where('user_id', Auth::id())->latest()->get();
        return view('pembeli.order_status', compact('orders'));
    }

    // 7. Konfirmasi Barang Diterima (Fungsi Baru)
    public function confirmReceived($id)
    {
        $order = Order::where('id', $id)->where('user_id', Auth::id())->firstOrFail();

        if ($order->status === 'Dikirim') {
            $order->update(['status' => 'Selesai']);
            return redirect()->back()->with('success', 'Pesanan telah selesai. Terima kasih!');
        }

        return redirect()->back()->with('error', 'Gagal memproses konfirmasi.');
    }

    // 8. Hapus Item Keranjang
    public function remove($id)
    {
        $cart = session()->get('cart', []);
        if(isset($cart[$id])) {
            unset($cart[$id]);
            session()->put('cart', $cart);
        }
        return redirect()->back()->with('success', 'Produk dihapus!');
    }
}