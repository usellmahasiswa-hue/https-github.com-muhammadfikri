<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | USell</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="bg-[#f8fafc] flex">

    <aside class="w-64 min-h-screen bg-white border-r border-gray-100 flex flex-col sticky top-0 h-screen">
        <div class="p-8 flex items-center gap-3">
            <div class="bg-blue-600 p-2 rounded-xl text-white shadow-lg shadow-blue-200">
                <i class="fas fa-shopping-bag text-lg"></i>
            </div>
            <span class="text-2xl font-extrabold tracking-tight text-[#1e2d58]">USell<span class="text-blue-600">.</span></span>
        </div>
        
        <nav class="flex-1 px-4 space-y-2">
            <p class="px-4 text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2">Main Menu</p>
            
            <a href="{{ route('admin.dashboard') }}" 
               class="flex items-center gap-3 p-3.5 rounded-xl transition-all duration-200 {{ request()->routeIs('admin.dashboard') ? 'bg-blue-50 text-blue-600 font-bold' : 'text-gray-500 hover:bg-gray-50' }}">
                <i class="fas fa-th-large w-5"></i> Dashboard
            </a>

            <a href="{{ route('admin.produk.index') }}" 
               class="flex items-center gap-3 p-3.5 rounded-xl transition-all duration-200 {{ request()->routeIs('admin.produk.index') ? 'bg-blue-50 text-blue-600 font-bold' : 'text-gray-500 hover:bg-gray-50' }}">
                <i class="fas fa-box w-5"></i> Kelola Produk
            </a>

            <a href="{{ route('admin.produk.create') }}" 
               class="flex items-center gap-3 p-3.5 rounded-xl transition-all duration-200 {{ request()->routeIs('admin.produk.create') ? 'bg-blue-50 text-blue-600 font-bold' : 'text-gray-500 hover:bg-gray-50' }}">
                <i class="fas fa-plus-circle w-5"></i> Tambah Produk
            </a>

            <a href="{{ route('admin.transaksi') }}" 
               class="flex items-center gap-3 p-3.5 rounded-xl transition-all duration-200 {{ request()->routeIs('admin.transaksi') ? 'bg-blue-50 text-blue-600 font-bold' : 'text-gray-500 hover:bg-gray-50' }}">
                <i class="fas fa-file-invoice-dollar w-5"></i> Transaksi
            </a>

            <a href="{{ route('admin.chat') }}" 
               class="flex items-center gap-3 p-3.5 rounded-xl transition-all duration-200 {{ request()->routeIs('admin.chat') ? 'bg-blue-50 text-blue-600 font-bold' : 'text-gray-500 hover:bg-gray-50' }}">
                <i class="fas fa-comment-dots w-5"></i> Chat Pembeli
            </a>
        </nav>

        <div class="p-6 border-t border-gray-50 space-y-2">
            <a href="#" class="flex items-center gap-3 px-4 py-2 text-sm font-medium text-gray-500 hover:text-blue-600 transition-colors">
                <i class="fas fa-cog"></i> Pengaturan
            </a>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="w-full flex items-center gap-3 px-4 py-3 text-sm font-bold text-red-500 hover:bg-red-50 rounded-xl transition-all">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </button>
            </form>
        </div>
    </aside>

    <div class="flex-1 flex flex-col min-w-0 overflow-hidden">
        <header class="bg-white/80 backdrop-blur-md border-b border-gray-100 sticky top-0 z-10 p-4 flex justify-between items-center px-8">
            <div class="text-sm font-medium text-gray-400">
                Selamat datang kembali, <span class="text-[#1e2d58] font-bold">{{ auth()->user()->name }}</span>
            </div>
            
            <div class="flex items-center gap-4">
                <button class="w-10 h-10 rounded-full bg-gray-50 text-gray-400 flex items-center justify-center hover:bg-gray-100 transition-colors">
                    <i class="far fa-bell"></i>
                </button>
                <div class="h-8 w-[1px] bg-gray-100 mx-2"></div>
                <div class="flex items-center gap-3">
                    <div class="text-right hidden sm:block">
                        <p class="text-sm font-bold text-[#1e2d58] leading-none">{{ auth()->user()->name }}</p>
                        <p class="text-[10px] font-medium text-blue-600 mt-1">Penjual Terverifikasi</p>
                    </div>
                    <img src="https://ui-avatars.com/api/?name={{ auth()->user()->name }}&background=0D8ABC&color=fff" 
                         class="w-10 h-10 rounded-xl border-2 border-white shadow-sm ring-1 ring-gray-100">
                </div>
            </div>
        </header>

        <main class="flex-1 overflow-y-auto p-8">
            {{-- Global Notifications --}}
            @if(session('success'))
                <div id="alert-success" class="mb-6 flex items-center p-4 text-green-800 rounded-2xl bg-green-50 border border-green-100 shadow-sm transition-all animate-fade-in">
                    <i class="fas fa-check-circle mr-3"></i>
                    <div class="text-sm font-bold">{{ session('success') }}</div>
                    <button onclick="document.getElementById('alert-success').remove()" class="ml-auto text-green-500 hover:text-green-700">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            @endif

            @yield('content')
        </main>
    </div>

    <script>
        // Auto hide notification after 5 seconds
        setTimeout(() => {
            const alert = document.getElementById('alert-success');
            if (alert) alert.style.display = 'none';
        }, 5000);
    </script>
</body>
</html>