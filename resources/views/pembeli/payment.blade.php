@extends('layouts.app')

@section('content')
<div class="bg-gray-50 min-h-screen py-12" x-data="{ 
    selectedBank: 'BCA',
    shippingAddress: '{{ Auth::user()->address ?? 'Alamat belum diatur di profil' }}'
}">
    <div class="container mx-auto px-6 max-w-6xl">
        <div class="flex flex-col lg:flex-row gap-8">
            
            <div class="lg:w-2/3 space-y-6">
                <div class="bg-white p-8 rounded-[2.5rem] shadow-sm border border-gray-100">
                    <div class="flex items-center gap-4 mb-4">
                        <div class="text-blue-600 bg-blue-50 p-3 rounded-xl">
                            <i class="fas fa-map-marker-alt text-xl"></i>
                        </div>
                        <h3 class="font-black text-[#1e2d58]">Alamat Pengiriman</h3>
                    </div>
                    <p class="text-gray-500 text-sm leading-relaxed" x-text="shippingAddress"></p>
                </div>

                <div class="bg-white p-8 rounded-[2.5rem] shadow-sm border border-gray-100">
                    <h3 class="font-black text-[#1e2d58] mb-6">Barang yang Dibeli</h3>
                    <div class="space-y-4">
                        @foreach($cart as $item)
                        <div class="flex items-center gap-4 p-4 bg-gray-50 rounded-2xl">
                            <img src="{{ asset('storage/' . ($item['image'] ?? '')) }}" class="w-16 h-16 object-cover rounded-xl shadow-sm">
                            <div class="flex-1">
                                <h4 class="font-bold text-[#1e2d58] text-sm">{{ $item['name'] }}</h4>
                                <p class="text-xs text-gray-400">{{ $item['quantity'] }} pcs x Rp {{ number_format($item['price'], 0, ',', '.') }}</p>
                            </div>
                            <p class="font-black text-[#1e2d58]">Rp {{ number_format($item['price'] * $item['quantity'], 0, ',', '.') }}</p>
                        </div>
                        @endforeach
                    </div>
                </div>

                <div class="bg-white p-8 rounded-[2.5rem] shadow-sm border border-gray-100">
                    <h3 class="font-black text-[#1e2d58] mb-6">Pilih Bank (Virtual Account)</h3>
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                        @php
                            $banks = [
                                'BCA' => 'https://upload.wikimedia.org/wikipedia/commons/5/5c/Bank_Central_Asia.svg',
                                'BNI' => 'https://upload.wikimedia.org/wikipedia/commons/0/03/Logo_BNI.svg',
                                'BRI' => 'https://upload.wikimedia.org/wikipedia/commons/2/2e/BRI_Logo.svg',
                                'MANDIRI' => 'https://upload.wikimedia.org/wikipedia/commons/a/ad/Bank_Mandiri_logo_2016.svg'
                            ];
                        @endphp

                        @foreach($banks as $name => $url)
                        <label class="cursor-pointer group">
                            <input type="radio" name="bank_name" value="{{ $name }}" class="peer hidden" x-model="selectedBank" @if($loop->first) checked @endif>
                            <div class="border-2 border-gray-100 rounded-2xl p-4 text-center transition peer-checked:border-blue-600 peer-checked:bg-blue-50 h-full flex flex-col items-center justify-center">
                                <img src="{{ $url }}" class="h-6 mx-auto mb-2" alt="{{ $name }}">
                                <span class="text-[10px] font-bold block">{{ $name }}</span>
                            </div>
                        </label>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="lg:w-1/3">
                <form action="{{ route('pembeli.processOrder') }}" method="POST">
                    @csrf
                    <input type="hidden" name="total" value="{{ $total }}">
                    <input type="hidden" name="bank_name" :value="selectedBank">

                    <div class="bg-[#1e2d58] p-8 rounded-[3rem] text-white shadow-2xl sticky top-8">
                        <h3 class="text-xl font-black mb-6">Ringkasan Tagihan</h3>
                        
                        <div class="space-y-4 mb-8">
                            <div class="flex justify-between text-sm">
                                <span class="text-blue-300">Subtotal</span>
                                <span class="font-bold">Rp {{ number_format($total - 15000, 0, ',', '.') }}</span>
                            </div>
                            <div class="flex justify-between text-sm">
                                <span class="text-blue-300">Biaya Ongkir</span>
                                <span class="font-bold">Rp 15.000</span>
                            </div>
                            <div class="flex justify-between text-sm">
                                <span class="text-blue-300">Diskon</span>
                                <span class="text-green-400 font-bold">- Rp 0</span>
                            </div>
                            <div class="pt-4 border-t border-white/10 flex justify-between items-end">
                                <div>
                                    <p class="text-blue-300 text-xs font-bold uppercase">Total Bayar</p>
                                    <h2 class="text-3xl font-black italic">Rp {{ number_format($total, 0, ',', '.') }}</h2>
                                </div>
                            </div>
                        </div>

                        <button type="submit" class="w-full bg-blue-600 hover:bg-blue-500 py-5 rounded-2xl font-black text-lg transition transform active:scale-95 shadow-xl">
                            BAYAR SEKARANG
                        </button>

                        <div class="mt-6 flex items-center gap-3 p-4 bg-white/5 rounded-2xl border border-white/10">
                            <i class="fas fa-clock text-blue-400"></i>
                            <p class="text-[10px] font-bold text-blue-100 uppercase leading-tight">
                                Batas waktu pembayaran adalah 24 jam setelah pesanan dibuat.
                            </p>
                        </div>
                    </div>
                </form>
            </div>

        </div>
    </div>
</div>
@endsection