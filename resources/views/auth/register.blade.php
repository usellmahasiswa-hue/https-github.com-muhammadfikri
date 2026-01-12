<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar - USell</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>.active-role { background-color: #1D8CF8 !important; color: white !important; }</style>
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen">
    <div class="bg-white p-8 rounded-xl shadow-md w-full max-w-md">
        <div class="flex items-center justify-center mb-6">
            <span class="text-3xl font-bold text-blue-500">USell</span>
        </div>
        <h2 class="text-2xl font-bold text-center mb-6">Daftar Akun Baru</h2>

        @if($errors->any())
            <div class="bg-red-100 text-red-600 p-2 mb-4 rounded text-sm">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('register.post') }}" method="POST">
            @csrf
            <div class="mb-4">
                <label class="block font-semibold">Username</label>
                <input type="text" name="username" class="w-full px-4 py-2 border rounded-xl" required>
            </div>
            <div class="mb-4">
                <label class="block font-semibold">Email</label>
                <input type="email" name="email" class="w-full px-4 py-2 border rounded-xl" required>
            </div>
            <div class="mb-4">
                <label class="block font-semibold">Kata Sandi</label>
                <input type="password" name="password" class="w-full px-4 py-2 border rounded-xl" required>
            </div>

            <p class="font-semibold mb-2">Daftar sebagai</p>
            <div class="flex bg-gray-50 rounded-xl p-1 mb-6 border">
                <input type="hidden" name="role" id="role-input" value="pembeli">
                <button type="button" id="btn-pembeli" onclick="setRole('pembeli')" class="flex-1 py-2 rounded-lg font-semibold active-role">Pembeli</button>
                <button type="button" id="btn-penjual" onclick="setRole('penjual')" class="flex-1 py-2 rounded-lg font-semibold text-gray-500">Penjual</button>
            </div>

            <button type="submit" class="w-full bg-blue-500 text-white font-bold py-3 rounded-xl">Daftar Sekarang</button>
        </form>
        <p class="text-center mt-4">Sudah punya akun? <a href="{{ route('login') }}" class="text-blue-500">Masuk</a></p>
    </div>

    <script>
        function setRole(role) {
            document.getElementById('role-input').value = role;
            document.getElementById('btn-pembeli').classList.toggle('active-role', role === 'pembeli');
            document.getElementById('btn-penjual').classList.toggle('active-role', role === 'penjual');
        }
    </script>
</body>
</html>