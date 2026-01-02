@extends('layouts.modern-dashboard')

@section('title', 'Dashboard Admin - Surya Rental Mobil')

@section('content')
<div class="space-y-8">
    <!-- Welcome Banner -->
    <div class="relative overflow-hidden rounded-3xl bg-gradient-to-r from-amber-500 to-orange-600 p-8 shadow-2xl">
        <div class="absolute right-0 top-0 h-64 w-64 translate-x-12 -translate-y-12 rounded-full bg-white/10 blur-3xl"></div>
        <div class="relative z-10 flex flex-col md:flex-row md:items-center md:justify-between gap-6">
            <div>
                <h1 class="text-3xl font-bold text-white mb-2">Dashboard Overview</h1>
                <p class="text-amber-100 text-lg">Selamat datang kembali, {{ Auth::guard('admin')->user()->nama }}! 👋</p>
            </div>
            <div class="flex items-center gap-3 bg-white/20 backdrop-blur-md px-4 py-2 rounded-2xl border border-white/20 text-white shadow-lg">
                <div class="p-2 bg-white/20 rounded-xl">
                    <i class="fas fa-calendar-alt"></i>
                </div>
                <div>
                    <p class="text-xs text-amber-100 uppercase tracking-wider font-semibold">Hari Ini</p>
                    <p class="font-bold">{{ date('d F Y') }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Stats Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-5 gap-6">
        <!-- Total Pendapatan Card -->
        <div class="bg-white/5 backdrop-blur-xl p-6 rounded-3xl shadow-xl border border-white/10 relative overflow-hidden group hover:bg-white/10 transition-all duration-300">
            <div class="flex items-start justify-between mb-8">
                <div class="p-4 bg-emerald-500/20 rounded-2xl text-emerald-400 group-hover:scale-110 transition-transform duration-300">
                    <i class="fas fa-wallet text-2xl"></i>
                </div>
                <span class="text-xs font-medium px-2.5 py-1 rounded-lg bg-emerald-500/10 text-emerald-400 border border-emerald-500/20">
                    Revenue
                </span>
            </div>
            <div>
                <h3 class="text-gray-400 text-sm font-medium mb-1">Total Pendapatan</h3>
                <div class="flex items-baseline gap-1.5">
                    <span class="text-lg font-semibold text-emerald-500">Rp</span>
                    <h2 class="text-3xl font-bold text-white tracking-tight truncate">{{ number_format($totalPendapatan, 0, ',', '.') }}</h2>
                </div>
            </div>
            <div class="absolute inset-0 z-20"></div>
        </div>

        <!-- Pelanggan Card -->
        <div class="bg-white/5 backdrop-blur-xl p-6 rounded-3xl shadow-xl border border-white/10 relative overflow-hidden group hover:bg-white/10 transition-all duration-300">
            <div class="flex items-start justify-between mb-8">
                <div class="p-4 bg-blue-500/20 rounded-2xl text-blue-400 group-hover:scale-110 transition-transform duration-300">
                    <i class="fas fa-users text-2xl"></i>
                </div>
                <span class="text-xs font-medium px-2.5 py-1 rounded-lg bg-blue-500/10 text-blue-400 border border-blue-500/20">
                    Total
                </span>
            </div>
            <div>
                <h3 class="text-gray-400 text-sm font-medium mb-1">Total Pelanggan</h3>
                <div class="flex items-baseline gap-2">
                    <h2 class="text-4xl font-bold text-white tracking-tight">{{ $jumlahPelanggan }}</h2>
                    <span class="text-sm text-gray-400">Orang</span>
                </div>
            </div>
            <a href="{{ route('customer.index') }}" class="absolute inset-0 z-20"></a>
        </div>

        <!-- Mobil Card -->
        <div class="bg-white/5 backdrop-blur-xl p-6 rounded-3xl shadow-xl border border-white/10 relative overflow-hidden group hover:bg-white/10 transition-all duration-300">
            <div class="flex items-start justify-between mb-8">
                <div class="p-4 bg-amber-500/20 rounded-2xl text-amber-400 group-hover:scale-110 transition-transform duration-300">
                    <i class="fas fa-car text-2xl"></i>
                </div>
                <span class="text-xs font-medium px-2.5 py-1 rounded-lg bg-amber-500/10 text-amber-400 border border-amber-500/20">
                    Armada
                </span>
            </div>
            <div>
                <h3 class="text-gray-400 text-sm font-medium mb-1">Total Mobil</h3>
                <div class="flex items-baseline gap-2">
                    <h2 class="text-4xl font-bold text-white tracking-tight">{{ $jumlahMobil }}</h2>
                    <span class="text-sm text-gray-400">Unit</span>
                </div>
            </div>
            <a href="{{ route('mobil.index') }}" class="absolute inset-0 z-20"></a>
        </div>

        <!-- Sewa Aktif Card -->
        <div class="bg-white/5 backdrop-blur-xl p-6 rounded-3xl shadow-xl border border-white/10 relative overflow-hidden group hover:bg-white/10 transition-all duration-300">
            <div class="flex items-start justify-between mb-8">
                <div class="p-4 bg-yellow-500/20 rounded-2xl text-yellow-400 group-hover:scale-110 transition-transform duration-300">
                    <i class="fas fa-clock text-2xl"></i>
                </div>
                <span class="text-xs font-medium px-2.5 py-1 rounded-lg bg-yellow-500/10 text-yellow-400 border border-yellow-500/20">
                    Berjalan
                </span>
            </div>
            <div>
                <h3 class="text-gray-400 text-sm font-medium mb-1">Sewa Aktif</h3>
                <div class="flex items-baseline gap-2">
                    <h2 class="text-4xl font-bold text-white tracking-tight">{{ $jumlahSewa }}</h2>
                    <span class="text-sm text-gray-400">Pesanan</span>
                </div>
            </div>
            <a href="{{ route('sewa.index') }}" class="absolute inset-0 z-20"></a>
        </div>

        <!-- Pesanan Selesai Card -->
        <div class="bg-white/5 backdrop-blur-xl p-6 rounded-3xl shadow-xl border border-white/10 relative overflow-hidden group hover:bg-white/10 transition-all duration-300">
            <div class="flex items-start justify-between mb-8">
                <div class="p-4 bg-green-500/20 rounded-2xl text-green-400 group-hover:scale-110 transition-transform duration-300">
                    <i class="fas fa-check-circle text-2xl"></i>
                </div>
                <span class="text-xs font-medium px-2.5 py-1 rounded-lg bg-green-500/10 text-green-400 border border-green-500/20">
                    Selesai
                </span>
            </div>
            <div>
                <h3 class="text-gray-400 text-sm font-medium mb-1">Riwayat Selesai</h3>
                <div class="flex items-baseline gap-2">
                    <h2 class="text-4xl font-bold text-white tracking-tight">{{ $jumlahSelesai }}</h2>
                    <span class="text-sm text-gray-400">Pesanan</span>
                </div>
            </div>
            <a href="{{ route('sewa.riwayat') }}" class="absolute inset-0 z-20"></a>
        </div>
    </div>

    <!-- Main Content Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Recent Transactions -->
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white/5 backdrop-blur-xl rounded-3xl shadow-xl border border-white/10 overflow-hidden">
                <div class="p-6 border-b border-white/10 flex justify-between items-center">
                    <div>
                        <h3 class="text-lg font-bold text-white">Transaksi Terbaru</h3>
                        <p class="text-sm text-gray-400">5 transaksi penyewaan terakhir</p>
                    </div>
                    <a href="{{ route('sewa.riwayat') }}" class="px-4 py-2 bg-white/5 hover:bg-white/10 text-gray-300 text-sm rounded-xl transition-colors border border-white/10">
                        Lihat Semua
                    </a>
                </div>
                
                <div class="overflow-x-auto">
                    <table class="w-full text-left">
                        <thead class="bg-white/5 text-gray-400 text-xs uppercase tracking-wider">
                            <tr>
                                <th class="px-6 py-4 font-semibold">Pelanggan</th>
                                <th class="px-6 py-4 font-semibold">Mobil</th>
                                <th class="px-6 py-4 font-semibold text-center">Status</th>
                                <th class="px-6 py-4 font-semibold text-right">Total</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-white/5">
                            @forelse($latestSewas as $sewa)
                            <tr class="hover:bg-white/5 transition-colors">
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        <div class="h-8 w-8 rounded-full bg-gradient-to-br from-gray-700 to-gray-800 flex items-center justify-center text-xs font-bold text-white border border-white/10">
                                            {{ substr($sewa->user->name, 0, 1) }}
                                        </div>
                                        <div>
                                            <p class="font-medium text-white text-sm">{{ $sewa->user->name }}</p>
                                            <p class="text-xs text-gray-500">{{ $sewa->no_kwitansi }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="text-gray-300 text-sm">{{ $sewa->detailPenyewaan->first()->mobil->merk_mobil ?? 'N/A' }}</span>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    @if($sewa->status == 'pending')
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-lg text-xs font-medium bg-yellow-500/10 text-yellow-500 border border-yellow-500/20">
                                            Undone
                                        </span>
                                    @elseif($sewa->status == 'menunggu_verifikasi')
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-lg text-xs font-medium bg-blue-500/10 text-blue-500 border border-blue-500/20">
                                            Verifikasi
                                        </span>
                                    @elseif($sewa->status == 'dikonfirmasi')
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-lg text-xs font-medium bg-green-500/10 text-green-500 border border-green-500/20">
                                            Aktif
                                        </span>
                                    @elseif($sewa->status == 'selesai')
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-lg text-xs font-medium bg-gray-500/10 text-gray-400 border border-gray-500/20">
                                            Selesai
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-lg text-xs font-medium bg-red-500/10 text-red-500 border border-red-500/20">
                                            Batal
                                        </span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <span class="font-bold text-amber-400 text-sm">Rp {{ number_format($sewa->total, 0, ',', '.') }}</span>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="px-6 py-8 text-center text-gray-500 text-sm">
                                    Belum ada transaksi.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Quick Actions & Info -->
        <div class="lg:col-span-1 space-y-6">
            <!-- Quick Actions -->
            <div class="bg-white/5 backdrop-blur-xl rounded-3xl p-6 shadow-xl border border-white/10">
                <h3 class="text-lg font-bold text-white mb-4">Aksi Cepat</h3>
                <div class="space-y-3">
                    <a href="{{ route('sewa.create') }}" class="flex items-center p-3 bg-gradient-to-r from-amber-500/20 to-orange-500/20 hover:from-amber-500/30 hover:to-orange-500/30 rounded-xl border border-amber-500/20 transition-all group">
                        <div class="p-2 bg-amber-500 rounded-lg mr-3 shadow-lg shadow-amber-500/20 group-hover:scale-110 transition-transform">
                            <i class="fas fa-plus text-white text-sm"></i>
                        </div>
                        <span class="font-medium text-amber-100">Buat Pesanan Baru</span>
                    </a>
                    
                    <a href="{{ route('mobil.create') }}" class="flex items-center p-3 bg-white/5 hover:bg-white/10 rounded-xl border border-white/5 hover:border-white/10 transition-all group">
                        <div class="p-2 bg-gray-800 rounded-lg mr-3 group-hover:scale-110 transition-transform">
                            <i class="fas fa-car text-gray-300"></i>
                        </div>
                        <span class="font-medium text-gray-300">Tambah Mobil</span>
                    </a>
                    
                    <a href="{{ route('customer.create') }}" class="flex items-center p-3 bg-white/5 hover:bg-white/10 rounded-xl border border-white/5 hover:border-white/10 transition-all group">
                        <div class="p-2 bg-gray-800 rounded-lg mr-3 group-hover:scale-110 transition-transform">
                            <i class="fas fa-user-plus text-gray-300"></i>
                        </div>
                        <span class="font-medium text-gray-300">Tambah Pelanggan</span>
                    </a>
                </div>
            </div>

            <!-- Helpful Info -->
            <div class="bg-gradient-to-br from-blue-900/40 to-indigo-900/40 backdrop-blur-xl rounded-3xl p-6 shadow-xl border border-blue-500/10">
                <div class="flex items-start gap-4">
                    <div class="p-3 bg-blue-500/20 rounded-xl text-blue-400">
                        <i class="fas fa-lightbulb text-xl"></i>
                    </div>
                    <div>
                        <h4 class="font-bold text-white mb-1">Tips Admin</h4>
                        <p class="text-sm text-blue-100/70 leading-relaxed">
                            Pastikan untuk selalu memverifikasi bukti pembayaran sebelum mengonfirmasi pesanan pelanggan.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
