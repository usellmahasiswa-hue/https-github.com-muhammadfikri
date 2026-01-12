@extends('layouts.admin')

@section('content')
<div class="p-8 bg-gray-50 min-h-screen">
    {{-- Header Section --}}
    <div class="mb-8 flex justify-between items-center">
        <div>
            <h1 class="text-2xl font-black text-[#1e2d58]">Riwayat Transaksi</h1>
            <p class="text-sm text-gray-400">Kelola dan pantau seluruh pesanan masuk.</p>
        </div>
        <button class="bg-white border border-gray-200 px-4 py-2 rounded-xl text-sm font-bold text-gray-600 hover:bg-gray-50 transition shadow-sm">
            <i class="fas fa-download mr-2"></i> Export Laporan
        </button>
    </div>

    {{-- Alert Success --}}
    @if(session('success'))
    <div class="mb-6 p-4 bg-green-500 text-white rounded-2xl shadow-lg flex items-center">
        <i class="fas fa-check-circle mr-3"></i>
        <span class="font-bold text-sm">{{ session('success') }}</span>
    </div>
    @endif

    {{-- Table Section --}}
    <div class="bg-white rounded-[2rem] border border-gray-100 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead class="bg-gray-50">
                    <tr class="text-[10px] font-black text-gray-400 uppercase tracking-widest">
                        <th class="px-6 py-5">ID Pesanan</th>
                        <th class="px-6 py-5">Pelanggan</th>
                        <th class="px-6 py-5">Tanggal Pesan</th>
                        <th class="px-6 py-5">Total Bayar</th>
                        <th class="px-6 py-5">Status</th>
                        <th class="px-6 py-5 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50 text-[#1e2d58]">
                    @forelse($transaksi as $item)
                    <tr class="hover:bg-gray-50/50 transition">
                        <td class="px-6 py-4 font-bold text-sm">#{{ $item->id }}</td>
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-full bg-blue-100 flex items-center justify-center text-[10px] font-black text-blue-600">
                                    {{ strtoupper(substr($item->user->name, 0, 2)) }}
                                </div>
                                <span class="text-sm font-medium">{{ $item->user->name }}</span>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-500">
                            {{ $item->created_at->format('d M Y, H:i') }}
                        </td>
                        <td class="px-6 py-4 text-sm font-black text-blue-900">
                            Rp {{ number_format($item->total_amount, 0, ',', '.') }}
                        </td>
                        <td class="px-6 py-4">
                            <form action="{{ route('admin.transaksi.updateStatus', $item->id) }}" method="POST" id="form-status-{{ $item->id }}">
                                @csrf
                                @method('PATCH')
                                <select name="status" onchange="document.getElementById('form-status-{{ $item->id }}').submit()" 
                                    class="text-[10px] font-black uppercase px-3 py-1 rounded-full border-none cursor-pointer focus:ring-0
                                    {{ $item->status == 'Selesai' ? 'bg-green-100 text-green-600' : 'bg-blue-100 text-blue-600' }}">
                                    <option value="Diproses" {{ $item->status == 'Diproses' ? 'selected' : '' }}>Diproses</option>
                                    <option value="Dikirim" {{ $item->status == 'Dikirim' ? 'selected' : '' }}>Dikirim</option>
                                    <option value="Selesai" {{ $item->status == 'Selesai' ? 'selected' : '' }}>Selesai</option>
                                    <option value="Dibatalkan" {{ $item->status == 'Dibatalkan' ? 'selected' : '' }}>Dibatalkan</option>
                                </select>
                            </form>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex justify-center items-center gap-2">
                                <button title="Detail Pesanan" class="p-2 text-gray-400 hover:text-blue-600 transition">
                                    <i class="fas fa-eye text-sm"></i>
                                </button>
                                
                                <form action="{{ route('admin.transaksi.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Hapus data transaksi ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-2 text-gray-400 hover:text-red-500 transition">
                                        <i class="fas fa-trash-alt text-sm"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-20 text-center text-gray-400 italic text-sm">
                            <i class="fas fa-box-open text-4xl mb-4 block opacity-20"></i>
                            Belum ada transaksi masuk.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="px-6 py-4 bg-gray-50/50 border-t border-gray-50">
            {{ $transaksi->links() }}
        </div>
    </div>
</div>
@endsection