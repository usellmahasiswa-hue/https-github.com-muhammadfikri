@extends('layouts.app')

@section('content')
<div class="bg-gray-50 min-h-screen py-10">
    <div class="container mx-auto px-6 max-w-7xl">
        <h1 class="text-3xl font-black text-[#1e2d58] mb-10">Checkout & Profil Pembeli</h1>

        <div class="flex flex-col lg:flex-row gap-8">
            <div class="lg:w-2/3 space-y-6">
                <div class="flex bg-gray-100 p-1 rounded-2xl shadow-inner">
                    <a href="#" class="flex-1 bg-white py-3 rounded-xl shadow-sm font-bold text-[#1e2d58] text-center">🛒 Keranjang</a>
                    <button class="flex-1 py-3 text-gray-400 font-bold cursor-default">📍 Alamat</button>
                    <a href="{{ route('pembeli.payment') }}" class="flex-1 py-3 text-gray-400 hover:text-[#1e2d58] font-bold text-center transition">💳 Pembayaran</a>
                    <button class="flex-1 py-3 text-gray-400 font-bold cursor-default">✅ Konfirmasi</button>
                </div>

                <div class="bg-white p-10 rounded-[2.5rem] shadow-sm border border-gray-100">
                    <h2 class="text-xl font-bold text-[#1e2d58] mb-1">Ringkasan Keranjang</h2>
                    <p class="text-sm text-gray-400 mb-8 font-medium">Review item keranjang Anda.</p>

                    <div class="space-y-6 mb-10">
                        @foreach($cart as $id => $item)
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-6">
                                <img src="{{ asset('storage/'.$item['image']) }}" class="w-16 h-16 rounded-xl object-cover shadow-sm">
                                <div>
                                    <h4 class="font-bold text-[#1e2d58]">{{ $item['name'] }}</h4>
                                    <p class="text-xs text-gray-400">{{ $item['quantity'] }} x Rp {{ number_format($item['price'], 0, ',', '.') }}</p>
                                </div>
                            </div>
                            <span class="font-bold text-[#1e2d58]">Rp {{ number_format($item['price'] * $item['quantity'], 0, ',', '.') }}</span>
                        </div>
                        @endforeach
                    </div>

                    <div class="border-t pt-6 space-y-3">
                        <div class="flex justify-between text-sm font-bold text-gray-400 uppercase">
                            <span>Subtotal</span>
                            <span>Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between text-sm font-bold text-gray-400 uppercase">
                            <span>Pengiriman</span>
                            <span>Rp {{ number_format($shipping, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between text-2xl font-black text-[#1e2d58] pt-4">
                            <span>Total</span>
                            <span class="text-blue-600">Rp {{ number_format($total, 0, ',', '.') }}</span>
                        </div>
                    </div>

                    <a href="{{ route('pembeli.payment') }}" 
                       class="w-full mt-10 bg-[#1e2d58] text-white py-5 rounded-2xl font-bold text-lg hover:bg-[#152042] transition shadow-lg inline-block text-center">
                        Lanjutkan ke Pembayaran
                    </a>
                </div>
            </div>

            <div class="lg:w-1/3 space-y-8">
                <div class="bg-white p-8 rounded-[2.5rem] shadow-sm border border-gray-100">
                    <h3 class="font-bold text-[#1e2d58] mb-6">Profil Saya</h3>
                    <div class="flex items-center gap-4 mb-8">
                        <div class="w-16 h-16 rounded-full overflow-hidden border-2 border-blue-50">
                            <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=1e2d58&color=fff" class="w-full h-full object-cover">
                        </div>
                        <div>
                            <h4 class="font-black text-[#1e2d58]">{{ Auth::user()->name }}</h4>
                            <p class="text-xs text-gray-400">{{ Auth::user()->email }}</p>
                        </div>
                    </div>
                    <button class="w-full py-3 border-2 border-gray-100 rounded-xl font-bold text-gray-600 hover:bg-gray-50 transition">Edit Profil</button>
                </div>

                <div class="bg-white p-8 rounded-[2.5rem] shadow-sm border border-gray-100">
                    <h3 class="font-bold text-[#1e2d58] mb-6">Riwayat Pesanan</h3>
                    <div class="space-y-5">
                        @forelse($history as $order)
                        <div class="flex justify-between items-center pb-4 border-b border-gray-50 last:border-0">
                            <div>
                                <p class="text-xs font-black text-[#1e2d58]">Pesanan #{{ $order->id }}</p>
                                <p class="text-[10px] text-gray-400 font-bold">{{ $order->created_at->format('Y-m-d') }}</p>
                            </div>
                            <span class="text-[10px] px-3 py-1 rounded-full font-black uppercase {{ $order->status == 'Selesai' ? 'bg-green-50 text-green-600' : 'bg-blue-50 text-blue-600' }}">
                                {{ $order->status }}
                            </span>
                        </div>
                        @empty
                        <p class="text-center text-xs text-gray-400 italic py-4">Belum ada transaksi.</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection