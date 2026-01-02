@extends('layouts.modern-dashboard')

@section('title', 'Riwayat Pesanan - Surya Rental Mobil')

@section('content')
<div class="space-y-6">
    <!-- Page Header -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-white">Riwayat Pesanan</h1>
            <p class="text-gray-400 text-sm">Daftar pesanan yang sudah selesai atau dibatalkan.</p>
        </div>
        <div class="mt-4 md:mt-0">
            <nav class="flex" aria-label="Breadcrumb">
                <ol class="inline-flex items-center space-x-1 md:space-x-3">
                    <li class="inline-flex items-center">
                        <a href="{{ route('customer.dashboard') }}" class="inline-flex items-center text-sm font-medium text-gray-400 hover:text-amber-500">
                            Dashboard
                        </a>
                    </li>
                    <li>
                        <div class="flex items-center">
                            <i class="fas fa-chevron-right text-gray-600 text-xs mx-2"></i>
                            <span class="text-sm font-medium text-gray-500">Riwayat</span>
                        </div>
                    </li>
                </ol>
            </nav>
        </div>
    </div>

    <!-- Table Card -->
    <div class="card overflow-hidden p-0">
        <div class="p-6 border-b border-white/10 bg-white/5">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <h3 class="text-lg font-bold text-white flex items-center gap-2">
                    <i class="fas fa-history text-amber-500"></i> Riwayat Pesanan
                </h3>
                <form action="{{ route('customer.riwayat') }}" method="GET" class="w-full md:w-auto flex flex-col md:flex-row gap-3">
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
                            placeholder="Cari Kwitansi / Mobil...">
                    </div>
                </form>
            </div>
        </div>
        
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="table-header border-b border-white/10">
                        <th class="py-4 px-6 font-semibold text-gray-400">No Kwitansi</th>
                        <th class="py-4 px-6 font-semibold text-gray-400">Tanggal</th>
                        <th class="py-4 px-6 font-semibold text-gray-400">Mobil</th>
                        <th class="py-4 px-6 font-semibold text-gray-400">Total</th>
                        <th class="py-4 px-6 font-semibold text-gray-400">Status</th>
                        <th class="py-4 px-6 font-semibold text-center text-gray-400">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/5">
                    @forelse($riwayat as $pesanan)
                    <tr class="table-row">
                        <td class="py-4 px-6">
                            <span class="font-mono text-sm font-medium text-gray-300 bg-white/10 px-2 py-1 rounded border border-white/5">
                                {{ $pesanan->no_kwitansi }}
                            </span>
                        </td>
                        <td class="py-4 px-6 text-gray-400 text-sm">{{ $pesanan->tanggal_transaksi->format('d/m/Y') }}</td>
                        <td class="py-4 px-6">
                            <div class="flex flex-wrap gap-1">
                                @forelse($pesanan->detailPenyewaan as $detail)
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-white/10 text-white border border-white/5">
                                        {{ $detail->mobil->merk_mobil ?? '-' }}
                                    </span>
                                @empty
                                    <span class="text-gray-500 text-xs">-</span>
                                @endforelse
                            </div>
                        </td>
                        <td class="py-4 px-6 text-green-400 font-bold text-sm">Rp {{ number_format($pesanan->total, 0, ',', '.') }}</td>
                        <td class="py-4 px-6">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium 
                                @if($pesanan->status == 'pending' || $pesanan->status == 'menunggu_verifikasi' || $pesanan->status == 'dibatalkan') bg-red-500/10 text-red-500 border border-red-500/20
                                @elseif($pesanan->status == 'dikonfirmasi') bg-blue-500/10 text-blue-500 border border-blue-500/20
                                @elseif($pesanan->status == 'selesai') bg-green-500/10 text-green-500 border border-green-500/20
                                @else bg-gray-500/10 text-gray-400 border border-gray-500/20 @endif">
                                {{ $pesanan->status_label }}
                            </span>
                        </td>
                        <td class="py-4 px-6 text-center space-x-2">
                            <a href="{{ route('customer.pesanan.show', $pesanan->no_kwitansi) }}?from=riwayat" class="inline-flex items-center px-3 py-1.5 bg-blue-500/10 text-blue-400 rounded-lg hover:bg-blue-500/20 transition-colors text-xs font-medium border border-blue-500/20" title="Detail">
                                <i class="fas fa-eye"></i>
                            </a>
                            @if($pesanan->status == 'selesai')
                            <a href="{{ route('customer.pesanan.cetak', $pesanan->no_kwitansi) }}" target="_blank" class="inline-flex items-center px-3 py-1.5 bg-amber-500/10 text-amber-400 rounded-lg hover:bg-amber-500/20 transition-colors text-xs font-medium border border-amber-500/20" title="Cetak Kwitansi">
                                <i class="fas fa-print"></i>
                            </a>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="py-12 text-center">
                            <div class="flex flex-col items-center justify-center text-gray-500">
                                <div class="w-16 h-16 bg-white/5 rounded-full flex items-center justify-center mb-3">
                                    <i class="fas fa-history text-3xl text-gray-600"></i>
                                </div>
                                <h5 class="text-lg font-medium text-gray-400 mb-1">Belum ada riwayat pesanan</h5>
                                <p class="text-sm text-gray-500">Pesanan yang sudah selesai atau dibatalkan akan muncul di sini.</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
