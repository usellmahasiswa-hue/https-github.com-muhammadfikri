<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>USell - Marketplace Mahasiswa</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    
    <style>
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="bg-gray-50 font-sans">
    <nav class="bg-white shadow-sm sticky top-0 z-50 border-b border-gray-100">
        <div class="container mx-auto px-6 py-4 flex justify-between items-center">
            <a href="{{ route('pembeli.dashboard') }}" class="text-2xl font-black text-[#1e2d58] tracking-tighter">U<span class="text-blue-600">Sell</span></a>
            
            <div class="flex items-center gap-8">
                <a href="{{ route('pembeli.dashboard') }}" class="text-sm font-bold text-gray-600 hover:text-blue-600 transition">Beranda</a>
                <a href="#" class="relative text-gray-500 hover:text-blue-600 transition" title="Keranjang Belanja">
                    <i class="fas fa-shopping-cart text-lg"></i>
                    <span class="absolute -top-2 -right-2 bg-red-500 text-white text-[10px] font-bold h-4 w-4 flex items-center justify-center rounded-full">0</span>
                </a>

                <a href="#" class="text-gray-500 hover:text-blue-600 transition" title="Chat Penjual">
                    <i class="fas fa-comment-dots text-lg"></i>
                </a>
                <div class="flex items-center gap-2 px-4 py-2 bg-blue-50 rounded-full">
                    <i class="fas fa-user-circle text-blue-600"></i>
                    <span class="text-xs font-bold text-[#1e2d58]">{{ Auth::user()->name }}</span>
                </div>
                <form action="{{ route('logout') }}" method="POST" class="inline">
                    @csrf
                    <button type="submit" class="text-xs font-black text-red-500 hover:underline uppercase tracking-widest transition">Keluar</button>
                </form>
            </div>
        </div>
    </nav>

    <main>
        @yield('content')
    </main>

    <footer class="bg-white border-t py-12 mt-20">
        <div class="container mx-auto px-6 text-center">
            <p class="text-gray-400 text-sm font-medium">&copy; 2026 USell Marketplace Mahasiswa. All rights reserved.</p>
        </div>
    </footer>
</body>
</html>