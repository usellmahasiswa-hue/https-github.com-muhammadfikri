@extends('layouts.app')

@section('content')
<div class="bg-gray-50 min-h-screen py-10" 
     x-data="{ 
        qty: 1, 
        stok: {{ (int)($product->stock ?? 0) }},
        productName: '{{ addslashes($product->name) }}',
        buyerName: '{{ Auth::user()->name }}'
     }" x-cloak>
    
    <div class="container mx-auto px-6">
        <div class="mb-8 text-left">
            <a href="{{ route('pembeli.dashboard') }}" class="inline-flex items-center gap-2 text-gray-500 hover:text-[#1e2d58] transition font-bold group">
                <i class="fas fa-arrow-left group-hover:-translate-x-1 transition"></i> Kembali ke Jelajah
            </a>
        </div>

        <div class="bg-white rounded-[3.5rem] shadow-2xl shadow-blue-900/5 border border-gray-100 overflow-hidden">
            <div class="flex flex-col lg:flex-row">
                
                <div class="lg:w-1/2 p-8 lg:p-12 bg-gray-50/30 border-r border-gray-100">
                    <div class="relative aspect-square rounded-[3rem] overflow-hidden bg-white shadow-inner border border-gray-100">
                        @if($product->images && count($product->images) > 0)
                            <img src="{{ asset('storage/' . $product->images[0]) }}" class="w-full h-full object-cover">
                        @else
                            <div class="w-full h-full flex flex-col items-center justify-center text-gray-200">
                                <i class="fas fa-image text-9xl"></i>
                            </div>
                        @endif
                        
                        <div class="absolute top-6 left-6">
                            <span class="bg-blue-600 text-white px-5 py-2 rounded-2xl text-[10px] font-black uppercase tracking-[0.2em] shadow-lg">
                                {{ $product->category }}
                            </span>
                        </div>
                    </div>
                </div>

                <div class="lg:w-1/2 p-8 lg:p-16 flex flex-col justify-center">
                    <div class="mb-8">
                        <h1 class="text-4xl lg:text-5xl font-black text-[#1e2d58] mb-4 tracking-tight leading-tight">
                            {{ $product->name }}
                        </h1>
                        <p class="text-blue-600 text-4xl font-black">
                            Rp {{ number_format($product->price, 0, ',', '.') }}
                        </p>
                    </div>

                    <div class="flex items-center gap-5 p-5 bg-gray-50 rounded-[2.5rem] border border-gray-100 mb-10 w-fit hover:border-blue-200 transition">
                        <div class="w-14 h-14 bg-white rounded-2xl flex items-center justify-center text-blue-600 shadow-sm border border-blue-50">
                            <i class="fas fa-store text-2xl"></i>
                        </div>
                        <div>
                            <p class="text-[10px] font-black text-gray-400 tracking-widest uppercase mb-0.5">Penjual Terverifikasi</p>
                            <h4 class="text-xl font-extrabold text-[#1e2d58] leading-none">
                                {{ $product->user->name ?? 'Admin Penjual' }}
                            </h4>
                        </div>
                    </div>

                    <div class="mb-10">
                        <h3 class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-3 italic">Deskripsi Produk</h3>
                        <p class="text-gray-600 leading-relaxed text-sm bg-white p-6 rounded-3xl border border-gray-50 shadow-sm">
                            {!! nl2br(e($product->description)) !!}
                        </p>
                    </div>

                    <div class="space-y-8">
                        <div class="flex items-center gap-8">
                            <span class="text-sm font-bold text-gray-700">Jumlah:</span>
                            <div class="flex items-center gap-4">
                                <button type="button" @click="if(qty > 1) qty--" class="w-11 h-11 flex items-center justify-center border-2 border-gray-100 rounded-2xl bg-white hover:bg-red-50 hover:text-red-500 transition shadow-sm font-bold text-xl">-</button>
                                
                                <div class="w-20 h-14 flex items-center justify-center border-2 border-blue-100 rounded-2xl bg-white shadow-md font-black text-2xl text-[#1e2d58]" x-text="qty"></div>
                                
                                <button type="button" @click="if(qty < stok) qty++" class="w-11 h-11 flex items-center justify-center border-2 border-gray-100 rounded-2xl bg-white hover:bg-green-50 hover:text-green-600 transition shadow-sm font-bold text-xl">+</button>
                            </div>
                            <span class="text-xs font-bold text-gray-400">Stok: <span x-text="stok"></span></span>
                        </div>

                        <div class="grid grid-cols-1 gap-4">
                            <form action="{{ route('cart.add') }}" method="POST">
                                @csrf
                                <input type="hidden" name="product_id" value="{{ $product->id }}">
                                <input type="hidden" name="quantity" :value="qty">
                                <button type="submit" :disabled="stok <= 0" class="w-full bg-[#1e2d58] hover:bg-[#152042] text-white py-5 rounded-[1.5rem] font-bold text-lg shadow-xl transition transform active:scale-95 disabled:bg-gray-300 disabled:cursor-not-allowed">
                                    <span x-show="stok > 0"><i class="fas fa-plus-circle mr-2"></i> Tambah ke Pesanan</span>
                                    <span x-show="stok <= 0">Maaf, Stok Habis</span>
                                </button>
                            </form>

                            <a href="{{ route('pembeli.checkout') }}" 
                               class="w-full bg-blue-600 hover:bg-blue-700 text-white py-5 rounded-[1.5rem] font-bold text-lg flex items-center justify-center gap-3 shadow-lg shadow-blue-200 transition transform active:scale-95">
                                <i class="fas fa-shopping-cart text-xl"></i> Masukkan Keranjang
                            </a>

                            @php $phone = $product->user->phone ?? '628123456789'; @endphp
                            <a :href="'https://wa.me/{{ $phone }}?text=Halo ' + '{{ $product->user->name ?? 'Penjual' }}' + ', saya ' + buyerName + '. Saya tertarik membeli ' + productName + ' (' + qty + ' unit).'" 
                               target="_blank"
                               class="w-full bg-white border-2 border-gray-100 text-gray-800 py-5 rounded-[1.5rem] font-bold text-lg flex items-center justify-center gap-3 hover:bg-gray-50 transition shadow-sm">
                                <i class="fab fa-whatsapp text-2xl text-green-500"></i> Hubungi Penjual
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection