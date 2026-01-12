@extends('layouts.app')

@section('content')
<div class="bg-gray-50 min-h-screen py-12">
    <div class="container mx-auto px-6 max-w-5xl">
        
        {{-- Header Section --}}
        <div class="flex items-center justify-between mb-10">
            <div>
                <h1 class="text-3xl font-black text-[#1e2d58]">Riwayat Pesanan</h1>
                <p class="text-gray-400 font-medium">Pantau status pembayaran dan pengiriman paket Anda</p>
            </div>
            <div class="hidden md:block">
                <i class="fas fa-history text-5xl text-gray-200"></i>
            </div>
        </div>

        {{-- Alert Success/Error --}}
        @if(session('success'))
            <div class="mb-6 p-4 bg-green-100 border-l-4 border-green-500 text-green-700 rounded-xl shadow-sm">
                <i class="fas fa-check-circle mr-2"></i> {{ session('success') }}
            </div>
        @endif

        <div class="space-y-6">
            @forelse($orders as $order)
            <div class="bg-white rounded-[2.5rem] shadow-sm border border-gray-100 transition-all hover:shadow-md overflow-hidden">
                <div class="p-8">
                    {{-- Header Kartu: Nomor Pesanan & Status --}}
                    <div class="flex flex-wrap justify-between items-center gap-4 mb-6">
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 bg-blue-50 rounded-2xl flex items-center justify-center text-blue-600">
                                <i class="fas fa-shopping-bag"></i>
                            </div>
                            <div>
                                <span class="text-[10px] font-black text-gray-400 uppercase tracking-widest">Nomor Pesanan</span>
                                <h3 class="text-lg font-black text-[#1e2d58]">#ORD-{{ $order->id }}{{ $order->created_at->format('Ymd') }}</h3>
                            </div>
                        </div>
                        
                        {{-- Badge Status --}}
                        <div>
                            @php
                                $statusClasses = [
                                    'Menunggu Pembayaran' => 'bg-amber-100 text-amber-600',
                                    'Diproses' => 'bg-blue-100 text-blue-600',
                                    'Dikirim' => 'bg-purple-100 text-purple-600',
                                    'Selesai' => 'bg-green-100 text-green-600',
                                    'Dibatalkan' => 'bg-red-100 text-red-600',
                                ];
                                $class = $statusClasses[$order->status] ?? 'bg-gray-100 text-gray-600';
                            @endphp
                            <span class="{{ $class }} px-6 py-2 rounded-full text-xs font-black uppercase tracking-wider">
                                {{ $order->status }}
                            </span>
                        </div>
                    </div>

                    {{-- Info Grid --}}
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-8 border-t border-gray-50 pt-6">
                        {{-- Info Pembayaran --}}
                        <div class="space-y-1">
                            <p class="text-[10px] font-black text-gray-400 uppercase">Metode & Total</p>
                            <p class="text-sm font-bold text-[#1e2d58] flex items-center gap-2">
                                <i class="fas fa-university text-gray-400"></i> {{ $order->payment_method }}
                            </p>
                            <p class="text-xl font-black text-blue-600">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</p>
                        </div>

                        {{-- Info Tanggal --}}
                        <div class="space-y-1">
                            <p class="text-[10px] font-black text-gray-400 uppercase">Waktu Transaksi</p>
                            <p class="text-sm font-bold text-[#1e2d58]">
                                <i class="far fa-calendar-alt text-gray-400 mr-1"></i> 
                                {{ \Carbon\Carbon::parse($order->created_at)->locale('id')->translatedFormat('d F Y') }}
                            </p>
                            <p class="text-xs text-gray-400 font-bold uppercase tracking-tighter">{{ $order->created_at->format('H:i') }} WIB</p>
                        </div>

                        {{-- Tombol Aksi Dinamis --}}
                        <div class="flex items-center md:justify-end">
                            @if($order->status == 'Menunggu Pembayaran')
                                <a href="{{ route('pembeli.success') }}" class="w-full md:w-auto bg-[#1e2d58] text-white px-8 py-3 rounded-2xl text-sm font-black hover:bg-blue-900 transition transform active:scale-95 shadow-lg shadow-blue-900/20 text-center">
                                    INSTRUKSI BAYAR
                                </a>
                            @elseif($order->status == 'Dikirim')
                                <form action="{{ route('pembeli.orderConfirm', $order->id) }}" method="POST" class="w-full md:w-auto">
                                    @csrf
                                    <button type="submit" onclick="return confirm('Apakah Anda yakin pesanan sudah diterima dengan baik?')" class="w-full bg-green-600 text-white px-8 py-3 rounded-2xl text-sm font-black hover:bg-green-700 transition shadow-lg shadow-green-900/20">
                                        KONFIRMASI TERIMA
                                    </button>
                                </form>
                            @else
                                <button class="w-full md:w-auto bg-gray-50 text-gray-400 px-8 py-3 rounded-2xl text-sm font-black cursor-not-allowed border border-gray-100">
                                    PESANAN {{ strtoupper($order->status) }}
                                </button>
                            @endif
                        </div>
                    </div>
                </div>

                {{-- Status Visual Progress --}}
                @if(!in_array($order->status, ['Menunggu Pembayaran', 'Dibatalkan']))
                <div class="bg-gray-50 px-8 py-5 border-t border-gray-100">
                    <div class="flex items-center gap-4 mb-2">
                        <div class="flex-1 h-3 bg-gray-200 rounded-full overflow-hidden p-[2px]">
                            @php
                                $widths = ['Diproses' => 'w-1/3', 'Dikirim' => 'w-2/3', 'Selesai' => 'w-full'];
                                $colors = ['Diproses' => 'bg-blue-500', 'Dikirim' => 'bg-purple-500', 'Selesai' => 'bg-green-500'];
                                $width = $widths[$order->status] ?? 'w-0';
                                $color = $colors[$order->status] ?? 'bg-gray-400';
                            @endphp
                            <div class="h-full {{ $color }} {{ $width }} rounded-full transition-all duration-1000"></div>
                        </div>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-[10px] font-black text-gray-500 uppercase flex items-center gap-2">
                            <i class="fas fa-info-circle text-blue-500"></i>
                            @if($order->status == 'Diproses') Penjual sedang menyiapkan barang Anda @endif
                            @if($order->status == 'Dikirim') Paket sedang dalam perjalanan ke lokasi Anda @endif
                            @if($order->status == 'Selesai') Transaksi selesai. Terima kasih sudah berbelanja! @endif
                        </span>
                        <a href="#" class="text-[10px] font-black text-blue-600 hover:underline uppercase tracking-widest">Lacak Detail</a>
                    </div>
                </div>
                @endif
            </div>
            @empty
            {{-- Empty State --}}
            <div class="text-center py-24 bg-white rounded-[3rem] border-2 border-dashed border-gray-100 shadow-inner">
                <div class="bg-gray-50 w-24 h-24 rounded-[2rem] flex items-center justify-center mx-auto mb-8 text-gray-300">
                    <i class="fas fa-box-open text-4xl"></i>
                </div>
                <h3 class="text-2xl font-black text-[#1e2d58]">Belum Ada Pesanan</h3>
                <p class="text-gray-400 mt-2 max-w-xs mx-auto font-medium">Sepertinya Anda belum berbelanja apapun hari ini.</p>
                <a href="{{ route('pembeli.dashboard') }}" class="inline-block mt-8 bg-blue-600 text-white px-10 py-4 rounded-2xl font-black shadow-xl shadow-blue-200 hover:bg-blue-700 transition transform hover:-translate-y-1">
                    Mulai Belanja Sekarang
                </a>
            </div>
            @endforelse
        </div>
    </div>
</div>
@endsection