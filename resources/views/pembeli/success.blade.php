@extends('layouts.app')

@section('content')
<div class="bg-gray-50 min-h-screen py-20">
    <div class="container mx-auto px-6 max-w-2xl">
        <div class="bg-white rounded-[4rem] shadow-2xl p-10 md:p-16 text-center border border-gray-100">
            
            <div class="w-20 h-20 bg-blue-50 text-blue-600 rounded-full flex items-center justify-center mx-auto mb-6">
                <i class="fas fa-clock text-3xl"></i>
            </div>

            <h1 class="text-2xl font-black text-[#1e2d58] mb-2">Selesaikan Pembayaran Dalam</h1>
            
            <div class="flex justify-center gap-4 mb-10" id="countdown">
                <div class="bg-[#1e2d58] text-white w-16 py-3 rounded-2xl">
                    <span id="hours" class="text-2xl font-black block">23</span>
                    <span class="text-[8px] uppercase font-bold text-blue-300">Jam</span>
                </div>
                <div class="bg-[#1e2d58] text-white w-16 py-3 rounded-2xl">
                    <span id="minutes" class="text-2xl font-black block">59</span>
                    <span class="text-[8px] uppercase font-bold text-blue-300">Menit</span>
                </div>
                <div class="bg-[#1e2d58] text-white w-16 py-3 rounded-2xl">
                    <span id="seconds" class="text-2xl font-black block">59</span>
                    <span class="text-[8px] uppercase font-bold text-blue-300">Detik</span>
                </div>
            </div>

            <div class="bg-blue-600 rounded-[3rem] p-8 text-white mb-10 relative shadow-xl shadow-blue-200">
                <p class="text-[10px] font-bold uppercase tracking-widest opacity-80 mb-2">Virtual Account {{ $payment['bank'] }}</p>
                <div class="flex items-center justify-center gap-4 mb-6">
                    <h2 class="text-3xl font-black tracking-widest" id="va_number">{{ $payment['va_number'] }}</h2>
                    <button onclick="copyVA()" class="hover:scale-110 transition">
                        <i class="fas fa-copy opacity-70"></i>
                    </button>
                </div>
                <div class="border-t border-white/20 pt-6 text-center">
                    <p class="text-[10px] font-bold opacity-80 uppercase mb-1">Total Tagihan</p>
                    <p class="text-2xl font-black italic">Rp {{ number_format($payment['total'], 0, ',', '.') }}</p>
                </div>
            </div>

            <div class="space-y-4">
                <a href="{{ route('pembeli.dashboard') }}" class="block w-full py-5 rounded-2xl font-black text-[#1e2d58] border-2 border-[#1e2d58] hover:bg-gray-50 transition">
                    Cek Status Pesanan
                </a>
            </div>
        </div>
    </div>
</div>

<script>
    function updateCountdown() {
        const deadline = new Date("{{ $payment['deadline_js'] }}").getTime();
        const now = new Date().getTime();
        const diff = deadline - now;

        if (diff <= 0) {
            document.getElementById('countdown').innerHTML = "<span class='text-red-500 font-bold uppercase'>Waktu Pembayaran Habis</span>";
            return;
        }

        const h = Math.floor((diff % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
        const m = Math.floor((diff % (1000 * 60 * 60)) / (1000 * 60));
        const s = Math.floor((diff % (1000 * 60)) / 1000);

        document.getElementById('hours').innerText = h < 10 ? '0' + h : h;
        document.getElementById('minutes').innerText = m < 10 ? '0' + m : m;
        document.getElementById('seconds').innerText = s < 10 ? '0' + s : s;
    }

    // Jalankan setiap 1 detik
    setInterval(updateCountdown, 1000);
    updateCountdown(); // Jalankan langsung saat load

    function copyVA() {
        const va = document.getElementById('va_number').innerText;
        navigator.clipboard.writeText(va);
        alert('Nomor Virtual Account berhasil disalin!');
    }
</script>
@endsection