@extends('layouts.app')

@section('content')
<div class="bg-gray-50 min-h-screen pb-20">
    <div class="container mx-auto px-6 pt-8">
        <div class="relative rounded-[2.5rem] overflow-hidden h-72 shadow-2xl shadow-blue-900/10 bg-blue-900">
            <img src="https://images.unsplash.com/photo-1523240715630-9918c1381e5b?auto=format&fit=crop&q=80" class="w-full h-full object-cover opacity-50">
            <div class="absolute inset-0 flex flex-col justify-center px-12 md:px-20 text-white">
                <h1 class="text-4xl md:text-5xl font-extrabold mb-3">Pasar Mahasiswa</h1>
                <p class="text-blue-100 text-lg max-w-md">Temukan kebutuhan kuliah dan karya kreatif teman sejawatmu.</p>
            </div>
        </div>
    </div>

    <div class="container mx-auto px-6 mt-12">
        <div class="max-w-2xl mx-auto mb-16 relative">
            <form action="{{ route('pembeli.dashboard') }}" method="GET">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari buku, kaos, atau jasa..." 
                    class="w-full py-5 px-14 rounded-2xl border-none shadow-xl shadow-blue-900/5 focus:ring-2 focus:ring-blue-500 outline-none text-sm font-medium">
                <i class="fas fa-search absolute left-6 top-1/2 -translate-y-1/2 text-gray-400"></i>
            </form>
        </div>

        <div class="flex flex-col lg:flex-row gap-10">
            <aside class="w-full lg:w-64">
                <div class="bg-white p-6 rounded-3xl border border-gray-100 shadow-sm sticky top-28">
                    <h3 class="font-bold text-gray-800 mb-6 uppercase tracking-widest text-[10px]">Filter Kategori</h3>
                    <div class="space-y-4">
                        @foreach(['Fashion', 'F&B', 'Jasa', 'Preloved'] as $cat)
                        <a href="{{ route('pembeli.dashboard', ['category' => $cat]) }}" 
                           class="flex items-center justify-between text-sm font-semibold {{ request('category') == $cat ? 'text-blue-600' : 'text-gray-500 hover:text-blue-600' }}">
                            {{ $cat }} <i class="fas fa-chevron-right text-[10px]"></i>
                        </a>
                        @endforeach
                        @if(request('category') || request('search'))
                            <a href="{{ route('pembeli.dashboard') }}" class="block pt-4 text-xs text-red-500 italic font-bold">Hapus Semua Filter</a>
                        @endif
                    </div>
                </div>
            </aside>

            <div class="flex-1">
                <h3 class="text-xl font-extrabold text-gray-800 mb-8 flex items-center gap-3">
                    Produk Terbaru <div class="h-1 w-12 bg-blue-600 rounded-full"></div>
                </h3>
                
                <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-8">
                    @forelse($products as $product)
                    <div class="bg-white rounded-[2rem] border border-gray-100 overflow-hidden hover:shadow-2xl transition-all duration-300 group">
                        <div class="h-56 relative overflow-hidden bg-gray-50">
                            @if($product->images && count($product->images) > 0)
                                <img src="{{ asset('storage/'.$product->images[0]) }}" class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
                            @else
                                <div class="w-full h-full flex items-center justify-center text-gray-300 italic"><i class="fas fa-image text-4xl"></i></div>
                            @endif
                        </div>
                        <div class="p-6">
                            <h4 class="font-bold text-gray-800 mb-1 truncate text-lg">{{ $product->name }}</h4>
                            <p class="text-blue-600 font-extrabold text-xl">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                            <a href="{{ route('pembeli.produk.show', $product->id) }}" class="block w-full mt-5 py-3 bg-gray-50 text-center text-gray-600 rounded-xl text-[10px] font-black uppercase tracking-widest hover:bg-blue-600 hover:text-white transition">
                                Lihat Detail
                            </a>
                        </div>
                    </div>
                    @empty
                    <div class="col-span-full py-20 text-center text-gray-400">
                        <i class="fas fa-box-open text-6xl mb-4 opacity-20"></i>
                        <p class="font-bold">Wah, belum ada produk nih.</p>
                    </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection