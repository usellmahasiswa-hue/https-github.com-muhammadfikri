@extends('layouts.admin')

@section('content')
<div class="p-8 bg-gray-50 min-h-screen">
    <div class="mb-8">
        <h1 class="text-2xl font-black text-[#1e2d58]">Dashboard Penjual</h1>
        <p class="text-sm text-gray-400">Pantau performa toko Anda hari ini.</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-10">
        <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm">
            <div class="flex justify-between items-start mb-4">
                <p class="text-gray-500 text-xs font-bold uppercase tracking-wider">Total Penjualan</p>
                <span class="text-blue-900 bg-blue-50 w-8 h-8 flex items-center justify-center rounded-lg">
                    <i class="fas fa-dollar-sign"></i>
                </span>
            </div>
            <h3 class="text-2xl font-black text-[#1e2d58]">Rp {{ number_format($totalSalesAmount, 0, ',', '.') }}</h3>
            <p class="text-[10px] text-green-500 font-bold mt-2">+15% dari bulan lalu</p>
        </div>

        <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm">
            <div class="flex justify-between items-start mb-4">
                <p class="text-gray-500 text-xs font-bold uppercase tracking-wider">Pesanan Tertunda</p>
                <span class="text-orange-400 bg-orange-50 w-8 h-8 flex items-center justify-center rounded-lg">
                    <i class="far fa-clock"></i>
                </span>
            </div>
            <h3 class="text-2xl font-black text-[#1e2d58]">{{ $pendingOrdersCount }}</h3>
            <p class="text-[10px] text-gray-400 font-bold mt-2">Perlu segera diproses</p>
        </div>

        <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm">
            <div class="flex justify-between items-start mb-4">
                <p class="text-gray-500 text-xs font-bold uppercase tracking-wider">Produk Aktif</p>
                <span class="text-green-500 bg-green-50 w-8 h-8 flex items-center justify-center rounded-lg">
                    <i class="fas fa-box-open"></i>
                </span>
            </div>
            <h3 class="text-2xl font-black text-[#1e2d58]">{{ $activeProductsCount }}</h3>
            <p class="text-[10px] text-gray-400 font-bold mt-2">Tersedia di etalase</p>
        </div>

        <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm">
            <div class="flex justify-between items-start mb-4">
                <p class="text-gray-500 text-xs font-bold uppercase tracking-wider">Pendapatan Bersih</p>
                <span class="text-blue-600 bg-blue-50 w-8 h-8 flex items-center justify-center rounded-lg">
                    <i class="fas fa-wallet"></i>
                </span>
            </div>
            <h3 class="text-2xl font-black text-[#1e2d58]">Rp {{ number_format($netIncome, 0, ',', '.') }}</h3>
            <p class="text-[10px] text-gray-400 font-bold mt-2">Setelah biaya platform</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <div class="bg-white rounded-[2rem] border border-gray-100 shadow-sm overflow-hidden">
            <div class="p-6 border-b border-gray-50 flex justify-between items-center">
                <h3 class="font-bold text-[#1e2d58]">Transaksi Terbaru</h3>
                <a href="{{ route('admin.transaksi') }}" class="text-blue-600 text-xs font-bold hover:underline">Lihat Semua</a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead class="bg-gray-50/50">
                        <tr class="text-[10px] font-black text-gray-400 uppercase tracking-widest">
                            <th class="px-6 py-4">Pembeli</th>
                            <th class="px-6 py-4">Total</th>
                            <th class="px-6 py-4">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @forelse($transaksiTerbaru as $item)
                        <tr class="hover:bg-gray-50/50 transition">
                            <td class="px-6 py-4">
                                <p class="text-sm font-bold text-[#1e2d58]">{{ $item->user->name }}</p>
                                <p class="text-[10px] text-gray-400">{{ $item->created_at->format('d M Y') }}</p>
                            </td>
                            <td class="px-6 py-4 text-sm font-black text-blue-900">Rp {{ number_format($item->total_amount, 0, ',', '.') }}</td>
                            <td class="px-6 py-4">
                                <span class="px-3 py-1 rounded-full text-[9px] font-black uppercase 
                                    {{ $item->status == 'Selesai' ? 'bg-green-100 text-green-600' : 'bg-blue-100 text-blue-600' }}">
                                    {{ $item->status }}
                                </span>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="3" class="px-6 py-10 text-center text-gray-400 italic text-xs">Belum ada transaksi masuk.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="bg-white rounded-[2rem] border border-gray-100 shadow-sm overflow-hidden">
            <div class="p-6 border-b border-gray-50 flex justify-between items-center">
                <h3 class="font-bold text-[#1e2d58]">Produk Anda</h3>
                <a href="{{ route('admin.produk.index') }}" class="text-blue-600 text-xs font-bold hover:underline">Kelola Stok</a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead class="bg-gray-50/50">
                        <tr class="text-[10px] font-black text-gray-400 uppercase tracking-widest">
                            <th class="px-6 py-4">Produk</th>
                            <th class="px-6 py-4">Harga</th>
                            <th class="px-6 py-4">Stok</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @forelse($produkTerbaru as $product)
                        <tr class="hover:bg-gray-50/50 transition">
                            <td class="px-6 py-4 flex items-center gap-3">
                                <img src="{{ asset('storage/' . ($product->images[0] ?? 'default.png')) }}" class="w-10 h-10 rounded-xl object-cover shadow-sm">
                                <span class="text-sm font-bold text-[#1e2d58]">{{ $product->name }}</span>
                            </td>
                            <td class="px-6 py-4 text-sm font-black text-blue-900">Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                            <td class="px-6 py-4">
                                <span class="text-xs font-bold {{ $product->stock <= 5 ? 'text-red-500' : 'text-gray-500' }}">
                                    {{ $product->stock }} Item
                                </span>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="3" class="px-6 py-10 text-center text-gray-400 italic text-xs">Anda belum menambahkan produk.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection