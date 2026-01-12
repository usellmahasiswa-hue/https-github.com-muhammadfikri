@extends('layouts.app')

@section('content')
<div class="bg-gray-50 min-h-screen py-12">
    <div class="container mx-auto px-6">
        <div class="flex flex-col lg:flex-row gap-10">
            
            <div class="lg:w-2/3">
                <div class="flex items-center justify-between mb-8">
                    <h1 class="text-3xl font-black text-[#1e2d58]">Keranjang Pesanan</h1>
                    <span class="bg-blue-100 text-blue-600 px-4 py-1 rounded-full text-xs font-bold uppercase">
                        {{ count($cartItems) }} Produk
                    </span>
                </div>

                @if(count($cartItems) > 0)
                    <div class="space-y-4">
                        @foreach($cartItems as $id => $details)
                            <div class="bg-white p-6 rounded-[2.5rem] shadow-sm border border-gray-100 flex flex-col md:flex-row items-center gap-6 relative group hover:shadow-md transition">
                                <div class="w-32 h-32 rounded-[2rem] overflow-hidden bg-gray-50 border border-gray-50 flex-shrink-0">
                                    <img src="{{ asset('storage/' . ($details['image'] ?? '')) }}" class="w-full h-full object-cover">
                                </div>

                                <div class="flex-1">
                                    <h3 class="text-xl font-black text-[#1e2d58] mb-1">{{ $details['name'] }}</h3>
                                    <p class="text-blue-600 font-bold mb-3">Rp {{ number_format($details['price'], 0, ',', '.') }}</p>
                                    
                                    <div class="flex items-center gap-4">
                                        <span class="text-xs font-bold text-gray-400 uppercase tracking-widest">Jumlah: {{ $details['quantity'] }}</span>
                                    </div>
                                </div>

                                <div class="text-right px-6">
                                    <p class="text-[10px] font-black text-gray-400 uppercase mb-1">Subtotal</p>
                                    <p class="text-xl font-black text-[#1e2d58]">
                                        Rp {{ number_format($details['price'] * $details['quantity'], 0, ',', '.') }}
                                    </p>
                                </div>

                                <form action="{{ route('cart.remove', $id) }}" method="POST" class="absolute top-6 right-6">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="w-10 h-10 bg-red-50 text-red-500 rounded-xl flex items-center justify-center hover:bg-red-500 hover:text-white transition shadow-sm">
                                        <i class="fas fa-trash-alt text-sm"></i>
                                    </button>
                                </form>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="bg-white p-20 rounded-[3.5rem] shadow-sm border border-gray-100 text-center">
                        <div class="w-32 h-32 bg-gray-50 rounded-full flex items-center justify-center mx-auto mb-6">
                            <i class="fas fa-shopping-basket text-5xl text-gray-200"></i>
                        </div>
                        <h2 class="text-2xl font-black text-[#1e2d58] mb-2">Keranjangmu masih kosong</h2>
                        <p class="text-gray-400 mb-8">Yuk, cari produk impianmu sekarang juga!</p>
                        <a href="{{ route('pembeli.dashboard') }}" class="inline-block bg-[#1e2d58] text-white px-10 py-4 rounded-2xl font-bold shadow-lg shadow-blue-900/20 hover:scale-105 transition">Mulai Belanja</a>
                    </div>
                @endif
            </div>

            @if(count($cartItems) > 0)
            <div class="lg:w-1/3">
                <div class="sticky top-10">
                    <div class="bg-[#1e2d58] p-10 rounded-[3.5rem] text-white shadow-2xl shadow-blue-900/40 relative overflow-hidden">
                        <div class="absolute -top-10 -right-10 w-40 h-40 bg-blue-500/10 rounded-full blur-3xl"></div>
                        
                        <h2 class="text-2xl font-black mb-8 relative">Ringkasan Pesanan</h2>
                        
                        <div class="space-y-4 mb-8 relative">
                            @php $total = 0 @endphp
                            @foreach($cartItems as $details)
                                @php $total += $details['price'] * $details['quantity'] @endphp
                            @endforeach
                            
                            <div class="flex justify-between text-blue-300 text-sm font-bold uppercase tracking-widest">
                                <span>Total Barang</span>
                                <span>{{ count($cartItems) }} Item</span>
                            </div>
                            <div class="h-[1px] bg-white/10 w-full my-4"></div>
                            <div class="flex justify-between items-end">
                                <span class="text-blue-200 font-bold">Total Tagihan</span>
                                <span class="text-3xl font-black italic">Rp {{ number_format($total, 0, ',', '.') }}</span>
                            </div>
                        </div>

                        <a href="{{ route('pembeli.payment') }}" class="block w-full bg-blue-600 hover:bg-blue-500 text-white text-center py-5 rounded-2xl font-black text-lg transition shadow-xl active:scale-95">
                            LANJUT KE PEMBAYARAN
                        </a>
                        
                        <p class="text-center text-[10px] text-blue-300/60 mt-6 uppercase font-black tracking-widest">
                            <i class="fas fa-shield-alt mr-1"></i> Aman & Terenkripsi
                        </p>
                    </div>

                    <a href="{{ route('pembeli.dashboard') }}" class="flex items-center justify-center gap-3 mt-6 text-gray-400 hover:text-[#1e2d58] font-bold transition">
                         <i class="fas fa-arrow-left"></i> Tambah Produk Lain
                    </a>
                </div>
            </div>
            @endif

        </div>
    </div>
</div>
@endsection