<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class CartController extends Controller
{
    /**
     * Menampilkan isi keranjang belanja
     */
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

    /**
     * Menambahkan produk ke keranjang (Session)
     */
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

    /**
     * Halaman Ringkasan Pembayaran & Pilih Bank
     */
    public function payment()
    {
        $cart = session()->get('cart', []);
        if(empty($cart)) return redirect()->route('pembeli.dashboard');

        $subtotal = 0;
        foreach ($cart as $item) { 
            $subtotal += $item['price'] * $item['quantity']; 
        }
        
        $discount = ($subtotal > 500000) ? ($subtotal * 0.05) : 0;
        $total = ($subtotal + 15000) - $discount;

        return view('pembeli.payment', compact('cart', 'total', 'discount', 'subtotal'));
    }

    /**
     * PROSES CHECKOUT: Simpan ke database sesuai Migrasi Anda
     */
    public function processOrder(Request $request)
    {
        // Validasi input
        $request->validate([
            'total' => 'required|numeric',
            'bank_name' => 'required',
        ]);

        // 1. Simpan ke database tabel 'orders'
        // Bagian ini membutuhkan $fillable di model Order.php agar tidak Error 500
        $order = Order::create([
            'user_id'        => Auth::id(),
            'total_amount'   => (int) $request->total, // Sesuai tipe data integer di migrasi
            'payment_method' => 'VA ' . $request->bank_name,
            'status'         => 'Menunggu Pembayaran' // Menimpa default 'Diproses' dari migrasi
        ]);

        // 2. Buat info pembayaran untuk halaman sukses
        $deadline = Carbon::now()->addHours(24);
        $va_number = '8801' . rand(1000000000, 9999999999);
        
        session()->put('payment_info', [
            'order_id'    => $order->id,
            'bank'        => $request->bank_name,
            'va_number'   => $va_number,
            'total'       => $request->total,
            'deadline_at' => $deadline->format('d M Y, H:i'),
            'deadline_js' => $deadline->toIso8601String() // Untuk timer realtime
        ]);

        // 3. Kosongkan keranjang
        session()->forget('cart');

        return redirect()->route('pembeli.success');
    }

    /**
     * Halaman Sukses dengan Virtual Account
     */
    public function success()
    {
        $payment = session()->get('payment_info');
        
        if (!$payment) {
            return redirect()->route('pembeli.orderStatus');
        }

        return view('pembeli.success', compact('payment'));
    }

    /**
     * HALAMAN STATUS PESANAN (Menampilkan data dari Database)
     */
    public function orderStatus()
    {
        // Mengambil pesanan milik user yang sedang login
        $orders = Order::where('user_id', Auth::id())
                       ->latest()
                       ->get();

        return view('pembeli.order_status', compact('orders'));
    }

    /**
     * Menghapus item dari keranjang
     */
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