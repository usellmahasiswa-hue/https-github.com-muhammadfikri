@extends('layouts.admin')

@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-bold text-gray-800">Edit Produk</h1>
    <p class="text-gray-500 text-sm">Perbarui informasi produk: <strong>{{ $product->name }}</strong></p>
</div>

<form action="{{ route('admin.produk.update', $product->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm">
                <h3 class="font-bold text-gray-800 mb-4">Informasi Produk</h3>
                <div class="space-y-4">
                    <input type="text" name="name" id="in_name" value="{{ $product->name }}" class="w-full px-4 py-2.5 border rounded-xl outline-none focus:ring-2 focus:ring-blue-100">
                    
                    <div class="grid grid-cols-2 gap-4">
                        <select name="category" id="in_cat" class="w-full px-4 py-2.5 border rounded-xl outline-none">
                            @foreach(['Elektronik', 'Buku', 'Pakaian', 'Hobi'] as $cat)
                                <option value="{{ $cat }}" {{ $product->category == $cat ? 'selected' : '' }}>{{ $cat }}</option>
                            @endforeach
                        </select>
                        <select name="condition" class="w-full px-4 py-2.5 border rounded-xl outline-none">
                            <option value="baru" {{ $product->condition == 'baru' ? 'selected' : '' }}>Baru</option>
                            <option value="preloved" {{ $product->condition == 'preloved' ? 'selected' : '' }}>Preloved</option>
                        </select>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <input type="number" name="price" id="in_price" value="{{ $product->price }}" class="w-full px-4 py-2.5 border rounded-xl outline-none">
                        <input type="number" name="stock" value="{{ $product->stock }}" class="w-full px-4 py-2.5 border rounded-xl outline-none">
                    </div>
                </div>
            </div>

            <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm">
                <h3 class="font-bold text-gray-800 mb-1">Ganti Media (Opsional)</h3>
                <p class="text-[10px] text-gray-400 mb-4 font-medium italic">*Mengunggah foto baru akan menghapus semua foto lama.</p>
                
                <div id="imageGallery" class="flex flex-wrap gap-4">
                    @if($product->images)
                        @foreach($product->images as $img)
                            <div class="w-24 h-24 rounded-2xl border overflow-hidden opacity-50 grayscale">
                                <img src="{{ asset('storage/'.$img) }}" class="w-full h-full object-cover">
                            </div>
                        @endforeach
                    @endif
                    <div id="addButton" onclick="document.getElementById('fileInput').click()" class="w-24 h-24 border-2 border-dashed border-gray-200 rounded-2xl flex flex-col items-center justify-center cursor-pointer hover:bg-gray-50 transition">
                        <i class="fas fa-sync text-gray-300 text-xl mb-1"></i>
                        <span class="text-[10px] font-bold text-gray-400">Ganti Semua</span>
                    </div>
                </div>
                <input type="file" id="fileInput" name="images[]" class="hidden" multiple accept="image/*" onchange="handleFileSelect(this)">
            </div>

            <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm">
                <textarea name="description" rows="5" class="w-full px-4 py-3 border rounded-xl outline-none">{{ $product->description }}</textarea>
                <div class="mt-8 flex justify-end gap-3">
                    <a href="{{ route('admin.produk.index') }}" class="px-8 py-3 bg-gray-100 text-gray-600 rounded-xl font-bold text-sm">Batal</a>
                    <button type="submit" class="px-8 py-3 bg-blue-600 text-white rounded-xl font-bold text-sm shadow-lg hover:bg-blue-700 transition">
                        Simpan Perubahan
                    </button>
                </div>
            </div>
        </div>
    </div>
</form>
@endsection