@extends('layouts.admin')

@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-bold text-gray-800">Tambah Produk Baru</h1>
    <p class="text-gray-500 text-sm">Lengkapi detail produk Anda untuk mulai berjualan.</p>
</div>

@if ($errors->any())
    <div class="mb-6 p-4 bg-red-50 border-l-4 border-red-500 text-red-700 rounded-r-xl">
        <p class="font-bold mb-1 text-sm">Terjadi kesalahan:</p>
        <ul class="list-disc ml-5 text-xs">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('admin.produk.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        
        <div class="lg:col-span-2 space-y-6">
            
            <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm">
                <h3 class="font-bold text-gray-800 mb-4 flex items-center gap-2">
                    <i class="fas fa-info-circle text-blue-500"></i> Informasi Produk
                </h3>
                <div class="space-y-4">
                    <div>
                        <label class="block text-xs font-bold text-gray-400 uppercase mb-1">Nama Produk</label>
                        <input type="text" name="name" id="in_name" placeholder="Contoh: Kamera Mirrorless Sony A7II" 
                            class="w-full px-4 py-2.5 border border-gray-200 rounded-xl outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-400 transition" required>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-gray-400 uppercase mb-1">Kategori</label>
                            <select name="category" id="in_cat" class="w-full px-4 py-2.5 border border-gray-200 rounded-xl outline-none focus:ring-2 focus:ring-blue-100 transition">
                                <option value="Fashion">Fashion</option>
                                <option value="F&B">F&B</option>
                                <option value="Jasa">Jasa</option>
                                <option value="Preloved">Preloved</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-400 uppercase mb-1">Kondisi</label>
                            <select name="condition" class="w-full px-4 py-2.5 border border-gray-200 rounded-xl outline-none focus:ring-2 focus:ring-blue-100 transition">
                                <option value="baru">Baru</option>
                                <option value="preloved">Preloved (Bekas)</option>
                            </select>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-gray-400 uppercase mb-1">Harga (Rp)</label>
                            <input type="number" name="price" id="in_price" placeholder="0" 
                                class="w-full px-4 py-2.5 border border-gray-200 rounded-xl outline-none focus:ring-2 focus:ring-blue-100 transition" required>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-400 uppercase mb-1">Stok Barang</label>
                            <input type="number" name="stock" value="1" min="1" 
                                class="w-full px-4 py-2.5 border border-gray-200 rounded-xl outline-none focus:ring-2 focus:ring-blue-100 transition">
                        </div>
                    </div>
                </div>
            </div>

            <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm">
                <h3 class="font-bold text-gray-800 mb-1 flex items-center gap-2">
                    <i class="fas fa-images text-blue-500"></i> Media Produk
                </h3>
                <p class="text-[11px] text-gray-400 mb-6 font-medium">Unggah hingga 4 foto. Foto pertama otomatis menjadi sampul utama.</p>
                
                <div id="imageGallery" class="flex flex-wrap gap-4">
                    <div id="addButton" onclick="document.getElementById('fileInput').click()" 
                        class="w-24 h-24 border-2 border-dashed border-gray-200 rounded-2xl flex flex-col items-center justify-center cursor-pointer hover:bg-gray-50 hover:border-blue-300 group transition">
                        <i class="fas fa-plus text-gray-300 text-xl mb-1 group-hover:text-blue-400"></i>
                        <span class="text-[10px] font-bold text-gray-400 group-hover:text-blue-400 uppercase">Tambah</span>
                    </div>
                </div>
                <input type="file" id="fileInput" name="images[]" class="hidden" multiple accept="image/*" onchange="handleFileSelect(this)">
            </div>

            <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm">
                <h3 class="font-bold text-gray-800 mb-4">Deskripsi Produk</h3>
                <textarea name="description" id="in_desc" rows="5" placeholder="Jelaskan detail produk Anda di sini..." 
                    class="w-full px-4 py-3 border border-gray-200 rounded-xl outline-none focus:ring-2 focus:ring-blue-100 transition"></textarea>
                
                <div class="mt-8 flex justify-end">
                    <button type="submit" class="px-10 py-3 bg-[#1e293b] text-white rounded-xl font-bold text-sm shadow-xl hover:bg-black hover:-translate-y-1 transition duration-300">
                        <i class="fas fa-paper-plane mr-2"></i> Publikasikan Produk
                    </button>
                </div>
            </div>
        </div>

        <div class="lg:col-span-1">
            <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm sticky top-6">
                <h3 class="font-bold text-gray-800 mb-4 text-xs uppercase tracking-widest flex items-center gap-2">
                    <span class="w-2 h-2 bg-green-500 rounded-full animate-pulse"></span> Live Preview
                </h3>
                <div class="border border-gray-100 rounded-[2rem] overflow-hidden shadow-2xl shadow-blue-900/5">
                    <div class="h-64 bg-gray-50 flex items-center justify-center overflow-hidden relative">
                        <img id="prev_main" src="" class="hidden w-full h-full object-cover">
                        <div id="prev_icon" class="text-center">
                            <i class="fas fa-image text-6xl text-gray-200"></i>
                            <p class="text-[10px] font-bold text-gray-300 uppercase mt-2">Belum Ada Foto</p>
                        </div>
                    </div>
                    <div class="p-6">
                        <span id="prev_badge" class="px-2 py-0.5 bg-blue-50 text-blue-600 text-[10px] font-black rounded uppercase mb-2 inline-block">Kategori</span>
                        <h4 id="prev_name" class="font-bold text-gray-800 text-xl truncate">Nama Produk</h4>
                        <div class="flex items-baseline gap-1 mt-1">
                            <p id="prev_price" class="text-blue-900 font-black text-2xl">Rp 0</p>
                        </div>
                        <hr class="my-4 border-gray-50">
                        <div class="flex justify-between items-center text-[10px] font-bold text-gray-400">
                            <span>KONDISI: <span id="prev_cond" class="text-gray-800 uppercase">-</span></span>
                            <span>STOK: <span id="prev_stock" class="text-gray-800">1</span></span>
                        </div>
                    </div>
                </div>
                <div class="mt-4 p-4 bg-blue-50 rounded-xl">
                    <p class="text-[10px] text-blue-700 leading-relaxed">
                        <i class="fas fa-lightbulb mr-1"></i> <strong>Tips:</strong> Gunakan foto dengan pencahayaan terang untuk menarik minat pembeli lebih cepat.
                    </p>
                </div>
            </div>
        </div>

    </div>
</form>

<script>
    let container = new DataTransfer(); 

    function handleFileSelect(input) {
        const files = Array.from(input.files);
        
        if (container.files.length + files.length > 4) {
            alert("Maksimal 4 foto saja!");
            return;
        }

        files.forEach(file => {
            container.items.add(file);
        });

        input.files = container.files; 
        renderThumbnails();
    }

    function renderThumbnails() {
        const gallery = document.getElementById('imageGallery');
        const addButton = document.getElementById('addButton');
        const prevMain = document.getElementById('prev_main');
        const prevIcon = document.getElementById('prev_icon');

        // Reset gallery view
        gallery.querySelectorAll('.thumb-wrapper').forEach(el => el.remove());

        Array.from(container.files).forEach((file, index) => {
            const reader = new FileReader();
            reader.onload = e => {
                const div = document.createElement('div');
                div.className = "thumb-wrapper relative w-24 h-24 rounded-2xl border border-gray-100 overflow-hidden shadow-sm bg-gray-50 animate-fadeIn";
                div.innerHTML = `
                    <img src="${e.target.result}" class="w-full h-full object-cover">
                    <button type="button" onclick="removeImage(${index})" 
                        class="absolute top-1 right-1 bg-red-500 text-white w-5 h-5 rounded-full text-[10px] flex items-center justify-center hover:bg-red-700 transition">
                        <i class="fas fa-times"></i>
                    </button>
                    ${index === 0 ? '<span class="absolute bottom-0 w-full bg-blue-600 text-[8px] text-white text-center font-bold py-1 uppercase tracking-tighter">Utama</span>' : ''}
                `;
                gallery.insertBefore(div, addButton);

                if(index === 0) {
                    prevMain.src = e.target.result;
                    prevMain.classList.remove('hidden');
                    prevIcon.classList.add('hidden');
                }
            }
            reader.readAsDataURL(file);
        });

        addButton.style.display = container.files.length >= 4 ? 'none' : 'flex';
        
        if(container.files.length === 0) {
            prevMain.classList.add('hidden');
            prevIcon.classList.remove('hidden');
        }
    }

    function removeImage(index) {
        const newContainer = new DataTransfer();
        Array.from(container.files).forEach((file, i) => {
            if(i !== index) newContainer.items.add(file);
        });
        container = newContainer;
        document.getElementById('fileInput').files = container.files;
        renderThumbnails();
    }

    // --- LOGIKA LIVE PREVIEW ---
    document.getElementById('in_name').oninput = e => {
        document.getElementById('prev_name').innerText = e.target.value || 'Nama Produk';
    };

    document.getElementById('in_price').oninput = e => {
        const val = parseInt(e.target.value) || 0;
        document.getElementById('prev_price').innerText = 'Rp ' + val.toLocaleString('id-ID');
    };

    document.getElementById('in_cat').onchange = e => {
        document.getElementById('prev_badge').innerText = e.target.value;
    };

    // Update info tambahan
    document.querySelector('select[name="condition"]').onchange = e => {
        document.getElementById('prev_cond').innerText = e.target.value;
    };
    
    document.querySelector('input[name="stock"]').oninput = e => {
        document.getElementById('prev_stock').innerText = e.target.value || 0;
    };
</script>

<style>
    @keyframes fadeIn {
        from { opacity: 0; transform: scale(0.9); }
        to { opacity: 1; transform: scale(1); }
    }
    .animate-fadeIn { animation: fadeIn 0.3s ease-out forwards; }
</style>
@endsection