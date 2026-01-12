@extends('layouts.admin')

@section('content')
<div class="container mx-auto">
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Kelola Produk</h1>
            <p class="text-gray-500 text-sm">Total produk aktif: {{ $products->total() }}</p>
        </div>
        
        <div class="flex items-center gap-3">
            <form action="{{ route('admin.produk.index') }}" method="GET" class="relative">
                <i class="fas fa-search absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-xs"></i>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama produk..." 
                       class="pl-9 pr-4 py-2 border border-gray-200 rounded-xl text-sm outline-none focus:ring-2 focus:ring-blue-100 w-64">
            </form>
            <a href="{{ route('admin.produk.create') }}" class="bg-blue-600 text-white px-5 py-2 rounded-xl text-sm font-bold shadow-lg shadow-blue-100 hover:bg-blue-700 transition">
                <i class="fas fa-plus mr-2"></i> Tambah
            </a>
        </div>
    </div>

    @if(session('success'))
    <div class="mb-6 p-4 bg-green-50 border border-green-100 text-green-700 rounded-xl flex items-center gap-3">
        <i class="fas fa-check-circle"></i>
        <span class="text-sm font-medium">{{ session('success') }}</span>
    </div>
    @endif

    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-gray-50/50 border-b border-gray-100">
                    <th class="px-6 py-4 text-[11px] font-bold text-gray-400 uppercase tracking-wider">Info Produk</th>
                    <th class="px-6 py-4 text-[11px] font-bold text-gray-400 uppercase tracking-wider">Kategori</th>
                    <th class="px-6 py-4 text-[11px] font-bold text-gray-400 uppercase tracking-wider">Harga</th>
                    <th class="px-6 py-4 text-[11px] font-bold text-gray-400 uppercase tracking-wider">Stok</th>
                    <th class="px-6 py-4 text-right text-[11px] font-bold text-gray-400 uppercase tracking-wider">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @forelse($products as $product)
                <tr class="hover:bg-gray-50/50 transition">
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-3">
                            <div class="w-12 h-12 rounded-lg bg-gray-100 border overflow-hidden flex-shrink-0">
                                @if($product->images && count($product->images) > 0)
                                    <img src="{{ asset('storage/' . $product->images[0]) }}" class="w-full h-full object-cover">
                                @else
                                    <div class="w-full h-full flex items-center justify-center text-gray-300">
                                        <i class="fas fa-image"></i>
                                    </div>
                                @endif
                            </div>
                            <div>
                                <h4 class="text-sm font-bold text-gray-800 line-clamp-1">{{ $product->name }}</h4>
                                <span class="text-[10px] px-2 py-0.5 rounded-full {{ $product->condition == 'baru' ? 'bg-green-100 text-green-600' : 'bg-orange-100 text-orange-600' }} font-bold uppercase">
                                    {{ $product->condition }}
                                </span>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4">
                        <span class="text-sm text-gray-600">{{ $product->category }}</span>
                    </td>
                    <td class="px-6 py-4">
                        <span class="text-sm font-bold text-gray-800">Rp{{ number_format($product->price, 0, ',', '.') }}</span>
                    </td>
                    <td class="px-6 py-4">
                        <span class="text-sm {{ $product->stock <= 5 ? 'text-red-500 font-bold' : 'text-gray-600' }}">
                            {{ $product->stock }} Unit
                        </span>
                    </td>
                    <td class="px-6 py-4 text-right">
                        <div class="flex justify-end gap-2">
                            <a href="{{ route('admin.produk.edit', $product->id) }}" 
                               class="w-8 h-8 flex items-center justify-center rounded-lg bg-blue-50 text-blue-600 hover:bg-blue-600 hover:text-white transition group" title="Edit">
                                <i class="fas fa-edit text-xs"></i>
                            </a>

                            <form action="{{ route('admin.produk.destroy', $product->id) }}" method="POST" 
                                  onsubmit="return confirm('Apakah Anda yakin ingin menghapus produk {{ $product->name }}?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="w-8 h-8 flex items-center justify-center rounded-lg bg-red-50 text-red-600 hover:bg-red-600 hover:text-white transition" title="Hapus">
                                    <i class="fas fa-trash text-xs"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-6 py-12 text-center">
                        <div class="flex flex-col items-center opacity-30">
                            <i class="fas fa-box-open text-5xl mb-3"></i>
                            <p class="text-sm">Belum ada produk ditemukan.</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6">
        {{ $products->links() }}
    </div>
</div>
@endsection