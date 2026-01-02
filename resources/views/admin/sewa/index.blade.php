@extends('layouts.modern-dashboard')

@section('title', 'Sewa Aktif - Surya Rental Mobil')

@section('content')
<div class="space-y-6">
    <!-- Page Header -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-white">Sewa Aktif</h1>
            <p class="text-gray-400 text-sm">Kelola transaksi penyewaan mobil aktif.</p>
        </div>
        <div class="mt-4 md:mt-0">
            <a href="{{ route('sewa.create') }}" class="btn-primary inline-flex items-center gap-2">
                <i class="fas fa-plus"></i> Tambah Sewa
            </a>
        </div>
    </div>

    <!-- Orders Table -->
    <div class="card overflow-hidden p-0">
        <div class="p-6 border-b border-white/10 bg-white/5">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <h3 class="text-lg font-bold text-white flex items-center gap-2">
                    <i class="fas fa-shopping-cart text-amber-500"></i> Daftar Sewa
                </h3>
                <form action="{{ route('sewa.index') }}" method="GET" class="w-full md:w-auto flex flex-col md:flex-row gap-3">
                    <select name="sort" onchange="this.form.submit()" 
                        class="pl-4 pr-8 py-2 rounded-xl border border-white/10 bg-white/5 text-white focus:outline-none focus:border-amber-500 focus:ring-1 focus:ring-amber-500 transition-colors text-sm">
                        <option value="latest" {{ request('sort') == 'latest' ? 'selected' : '' }} class="bg-gray-900">Terbaru</option>
                        <option value="oldest" {{ request('sort') == 'oldest' ? 'selected' : '' }} class="bg-gray-900">Terlama</option>
                    </select>

                    <select name="status" onchange="this.form.submit()" 
                        class="pl-4 pr-8 py-2 rounded-xl border border-white/10 bg-white/5 text-white focus:outline-none focus:border-amber-500 focus:ring-1 focus:ring-amber-500 transition-colors text-sm">
                        <option value="" class="bg-gray-900">Semua Status</option>
                        <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }} class="bg-gray-900">Menunggu Bayar</option>
                        <option value="menunggu_verifikasi" {{ request('status') == 'menunggu_verifikasi' ? 'selected' : '' }} class="bg-gray-900">Menunggu Verifikasi</option>
                        <option value="dikonfirmasi" {{ request('status') == 'dikonfirmasi' ? 'selected' : '' }} class="bg-gray-900">Dikonfirmasi</option>
                    </select>
                    
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-search text-gray-400"></i>
                        </div>
                        <input type="text" name="search" value="{{ request('search') }}" 
                            class="w-full md:w-64 pl-10 pr-4 py-2 rounded-xl border border-white/10 bg-white/5 text-white placeholder-gray-400 focus:outline-none focus:border-amber-500 focus:ring-1 focus:ring-amber-500 transition-colors text-sm"
                            placeholder="Cari Kwitansi / Nama...">
                    </div>
                </form>
            </div>
        </div>
        
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="table-header border-b border-white/10">
                        <th class="py-4 px-6 font-semibold text-gray-400">No Kwitansi</th>
                        <th class="py-4 px-6 font-semibold text-gray-400">Customer</th>
                        <th class="py-4 px-6 font-semibold text-gray-400">Tanggal</th>
                        <th class="py-4 px-6 font-semibold text-gray-400">Mobil</th>
                        <th class="py-4 px-6 font-semibold text-gray-400">Total</th>
                        <th class="py-4 px-6 font-semibold text-gray-400">Status</th>
                        <th class="py-4 px-6 font-semibold text-center text-gray-400">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/5">
                    @forelse($sewas as $sewa)
                    <tr class="table-row">
                        <td class="py-4 px-6">
                            <span class="font-mono text-sm font-medium text-gray-300 bg-white/10 px-2 py-1 rounded border border-white/5">
                                {{ $sewa->no_kwitansi }}
                            </span>
                        </td>
                        <td class="py-4 px-6 font-medium text-white">{{ $sewa->user->name ?? '-' }}</td>
                        <td class="py-4 px-6 text-gray-400 text-sm">{{ $sewa->tanggal_transaksi->format('d/m/Y') }}</td>
                        <td class="py-4 px-6">
                            <div class="flex flex-wrap gap-1">
                                @forelse($sewa->detailPenyewaan as $detail)
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-white/10 text-white border border-white/5">
                                        {{ $detail->mobil->merk_mobil ?? '-' }}
                                    </span>
                                @empty
                                    <span class="text-gray-500 text-xs">-</span>
                                @endforelse
                            </div>
                        </td>
                        <td class="py-4 px-6 text-green-400 font-bold text-sm">Rp {{ number_format($sewa->total, 0, ',', '.') }}</td>
                        <td class="py-4 px-6">
                            <form action="{{ route('sewa.updateStatus', $sewa->no_kwitansi) }}" method="POST" class="inline-block">
                                @csrf
                                @method('PATCH')
                                <select name="status" class="text-xs px-2.5 py-1 rounded-full font-medium border focus:outline-none focus:ring-2 focus:ring-amber-500/50 transition-colors cursor-pointer min-w-[140px]
                                    @if($sewa->status == 'pending' || $sewa->status == 'menunggu_verifikasi') bg-red-500/10 text-red-500 border-red-500/20 hover:bg-red-500/20
                                    @elseif($sewa->status == 'dikonfirmasi') bg-blue-500/10 text-blue-500 border-blue-500/20 hover:bg-blue-500/20
                                    @elseif($sewa->status == 'selesai') bg-green-500/10 text-green-500 border-green-500/20 hover:bg-green-500/20
                                    @else bg-gray-500/10 text-gray-400 border-gray-500/20 hover:bg-gray-500/20 @endif" 
                                    onchange="if(confirm('Update status pesanan ini?')) this.form.submit();">
                                    <option value="pending" class="bg-gray-900 text-white" {{ $sewa->status == 'pending' ? 'selected' : '' }}>Menunggu Bayar</option>
                                    <option value="menunggu_verifikasi" class="bg-gray-900 text-white" {{ $sewa->status == 'menunggu_verifikasi' ? 'selected' : '' }}>Menunggu Verifikasi</option>
                                    <option value="dikonfirmasi" class="bg-gray-900 text-white" {{ $sewa->status == 'dikonfirmasi' ? 'selected' : '' }}>Dikonfirmasi</option>
                                    <option value="selesai" class="bg-gray-900 text-white" {{ $sewa->status == 'selesai' ? 'selected' : '' }}>Selesai</option>
                                    <option value="dibatalkan" class="bg-gray-900 text-white" {{ $sewa->status == 'dibatalkan' ? 'selected' : '' }}>Dibatalkan</option>
                                </select>
                            </form>
                        </td>
                        <td class="py-4 px-6 text-center space-x-2">
                            <a href="{{ route('sewa.detail', $sewa->no_kwitansi) }}" class="inline-flex items-center px-3 py-1.5 bg-blue-500/10 text-blue-400 rounded-lg hover:bg-blue-500/20 transition-colors text-xs font-medium border border-blue-500/20" title="Detail">
                                <i class="fas fa-eye"></i>
                            </a>
                            
                            <form action="{{ route('sewa.updateStatus', $sewa->no_kwitansi) }}" method="POST" class="d-inline inline-block">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="status" value="dibatalkan">
                                <button type="submit" class="inline-flex items-center px-3 py-1.5 bg-red-500/10 text-red-400 rounded-lg hover:bg-red-500/20 transition-colors text-xs font-medium border border-red-500/20" onclick="return confirm('Yakin batalkan pesanan ini?')" title="Batalkan Pesanan">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="py-12 text-center">
                            <div class="flex flex-col items-center justify-center text-gray-500">
                                <div class="w-16 h-16 bg-white/5 rounded-full flex items-center justify-center mb-3">
                                    <i class="fas fa-inbox text-3xl text-gray-600"></i>
                                </div>
                                <h5 class="text-lg font-medium text-gray-400 mb-1">Belum ada sewa aktif</h5>
                                <p class="text-sm text-gray-500">Transaksi sewa akan muncul di sini.</p>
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
