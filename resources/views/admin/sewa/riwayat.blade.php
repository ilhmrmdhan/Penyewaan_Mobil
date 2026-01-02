@extends('layouts.modern-dashboard')

@section('title', 'Riwayat Pesanan - Surya Rental Mobil')

@section('content')
<div class="space-y-6">
    <!-- Page Header -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-white">Riwayat Pesanan</h1>
            <p class="text-gray-300 text-sm">Daftar pesanan yang sudah selesai atau dibatalkan.</p>
        </div>
        <div class="mt-4 md:mt-0">
            <ol class="flex items-center space-x-2 text-sm text-gray-300">
                <li><a href="{{ route('admin.dashboard') }}" class="hover:text-amber-400 transition-colors">Dashboard</a></li>
                <li><span class="text-gray-400">/</span></li>
                <li class="text-white font-medium">Riwayat Pesanan</li>
            </ol>
        </div>
    </div>

    <!-- Main Card -->
    <div class="card overflow-hidden p-0">
        <div class="p-6 border-b border-white/10 flex justify-between items-center">
            <div class="w-full flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <h3 class="text-lg font-bold text-white flex items-center gap-2">
                    <i class="fas fa-history text-amber-400"></i> Riwayat Pesanan
                </h3>
                <form action="{{ route('sewa.riwayat') }}" method="GET" class="w-full md:w-auto flex flex-col md:flex-row gap-3">
                    <select name="sort" onchange="this.form.submit()" 
                        class="pl-4 pr-8 py-2 rounded-xl border border-white/10 bg-white/5 text-white focus:outline-none focus:border-amber-500 focus:ring-1 focus:ring-amber-500 transition-colors text-sm">
                        <option value="latest" {{ request('sort') == 'latest' ? 'selected' : '' }} class="bg-gray-900">Terbaru</option>
                        <option value="oldest" {{ request('sort') == 'oldest' ? 'selected' : '' }} class="bg-gray-900">Terlama</option>
                    </select>

                    <select name="status" onchange="this.form.submit()" 
                        class="pl-4 pr-8 py-2 rounded-xl border border-white/10 bg-white/5 text-white focus:outline-none focus:border-amber-500 focus:ring-1 focus:ring-amber-500 transition-colors text-sm">
                        <option value="" class="bg-gray-900">Semua Status</option>
                        <option value="selesai" {{ request('status') == 'selesai' ? 'selected' : '' }} class="bg-gray-900">Selesai</option>
                        <option value="dibatalkan" {{ request('status') == 'dibatalkan' ? 'selected' : '' }} class="bg-gray-900">Dibatalkan</option>
                    </select>
                    
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-search text-gray-400"></i>
                        </div>
                        <input type="text" name="search" value="{{ request('search') }}" 
                            class="w-full md:w-64 pl-10 pr-4 py-2 rounded-xl border border-white/10 bg-white/5 text-white placeholder-gray-400 focus:outline-none focus:border-amber-500 focus:ring-1 focus:ring-amber-500 transition-colors text-sm"
                            placeholder="Cari No Kwitansi / Nama...">
                    </div>
                </form>
            </div>
        </div>
        
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="table-header border-b border-white/10">
                        <th class="py-4 px-6 font-semibold text-white">No Kwitansi</th>
                        <th class="py-4 px-6 font-semibold text-white">Customer</th>
                        <th class="py-4 px-6 font-semibold text-white">Tanggal</th>
                        <th class="py-4 px-6 font-semibold text-white">Total</th>
                        <th class="py-4 px-6 font-semibold text-white">Status</th>
                        <th class="py-4 px-6 font-semibold text-right text-white">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/5">
                    @forelse($sewas as $sewa)
                    <tr class="table-row">
                        <td class="py-4 px-6">
                            <span class="font-mono text-sm bg-blue-500/10 text-blue-400 px-2 py-1 rounded border border-blue-500/20">
                                {{ $sewa->no_kwitansi }}
                            </span>
                        </td>
                        <td class="py-4 px-6 font-medium text-gray-200">{{ $sewa->user->name ?? '-' }}</td>
                        <td class="py-4 px-6 text-gray-300">{{ $sewa->tanggal_transaksi->format('d/m/Y') }}</td>
                        <td class="py-4 px-6 text-green-400 font-bold">Rp {{ number_format($sewa->total, 0, ',', '.') }}</td>
                        <td class="py-4 px-6">
                            @if($sewa->status == 'selesai')
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-500/10 text-green-400 border border-green-500/20">
                                    Selesai
                                </span>
                            @else
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-500/10 text-red-400 border border-red-500/20">
                                    Dibatalkan
                                </span>
                            @endif
                        </td>
                        <td class="py-4 px-6 text-right space-x-2">
                            <a href="{{ route('sewa.detail', $sewa->no_kwitansi) }}?from=riwayat" class="inline-flex items-center px-3 py-1.5 bg-blue-500/10 text-blue-400 rounded-lg hover:bg-blue-500/20 transition-colors text-xs font-medium border border-blue-500/20" title="Detail">
                                <i class="fas fa-eye"></i>
                            </a>
                            @if($sewa->status == 'selesai')
                            <a href="{{ route('sewa.cetak', $sewa->no_kwitansi) }}" target="_blank" class="inline-flex items-center px-3 py-1.5 bg-amber-500/10 text-amber-400 rounded-lg hover:bg-amber-500/20 transition-colors text-xs font-medium border border-amber-500/20" title="Cetak">
                                <i class="fas fa-print"></i>
                            </a>
                            @endif
                            <form action="{{ route('sewa.destroy', $sewa->no_kwitansi) }}?from=riwayat" method="POST" class="d-inline inline-block">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="inline-flex items-center px-3 py-1.5 bg-red-500/10 text-red-400 rounded-lg hover:bg-red-500/20 transition-colors text-xs font-medium border border-red-500/20" onclick="return confirm('Yakin hapus riwayat pesanan ini?')" title="Hapus Riwayat">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="py-12 text-center text-gray-400">
                            <i class="fas fa-history text-4xl mb-3 text-gray-600"></i>
                            <p>Belum ada riwayat pesanan.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
