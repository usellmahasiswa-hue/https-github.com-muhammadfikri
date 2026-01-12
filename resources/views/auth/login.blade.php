<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - USell</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .active-role { background-color: #3b82f6 !important; color: white !important; }
        .inactive-role { color: #6b7280 !important; }
    </style>
</head>
<body class="bg-gray-50 flex items-center justify-center min-h-screen">

    <div class="bg-white p-8 rounded-2xl shadow-sm w-full max-w-sm border border-gray-100">
        <div class="flex flex-col items-center justify-center mb-8">
            <div class="bg-blue-500 p-2 rounded-xl mb-3">
                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                </svg>
            </div>
            <span class="text-3xl font-bold text-blue-500 tracking-tight">USell</span>
        </div>

        <h2 class="text-2xl font-bold text-center text-gray-800 mb-8">Masuk ke Akun Anda</h2>

        @if(session('success'))
            <div class="bg-green-100 text-green-700 p-3 rounded-lg mb-4 text-sm text-center">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="bg-red-100 text-red-600 p-3 rounded-lg mb-4 text-sm">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('login.post') }}" method="POST">
            @csrf
            <div class="mb-5">
                <label class="block text-gray-700 font-semibold mb-2 text-sm">Email atau Username</label>
                <input type="email" name="email" placeholder="email@mahasiswa.ac.id" required
                    class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-400 transition bg-gray-50 focus:bg-white">
            </div>

            <div class="mb-2">
                <label class="block text-gray-700 font-semibold mb-2 text-sm">Kata Sandi</label>
                <input type="password" name="password" placeholder="******" required
                    class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-400 transition bg-gray-50 focus:bg-white">
            </div>

            <div class="text-right mb-6">
                <a href="#" class="text-blue-500 text-xs font-bold hover:underline">Lupa Kata Sandi?</a>
            </div>

            <button type="submit" class="w-full bg-blue-500 text-white font-bold py-3.5 rounded-xl hover:bg-blue-600 transition duration-200 shadow-lg shadow-blue-100 mb-6">
                Masuk
            </button>
        </form>

        <p class="text-center text-sm text-gray-500">
            Belum punya akun? <a href="{{ route('register') }}" class="text-blue-500 font-bold hover:underline">Daftar Akun Baru</a>
        </p>
    </div>

    <script>
        function setRole(role) {
            document.getElementById('role-input').value = role;
            const btnPembeli = document.getElementById('btn-pembeli');
            const btnPenjual = document.getElementById('btn-penjual');

            if(role === 'pembeli') {
                btnPembeli.className = "flex-1 py-2.5 rounded-lg text-sm font-bold transition-all active-role";
                btnPenjual.className = "flex-1 py-2.5 rounded-lg text-sm font-bold transition-all inactive-role";
            } else {
                btnPenjual.className = "flex-1 py-2.5 rounded-lg text-sm font-bold transition-all active-role";
                btnPembeli.className = "flex-1 py-2.5 rounded-lg text-sm font-bold transition-all inactive-role";
            }
        }
    </script>
</body>
</html>