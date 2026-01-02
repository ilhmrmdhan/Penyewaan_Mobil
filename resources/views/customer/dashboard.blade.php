@extends('layouts.modern-dashboard')

@section('title', 'Dashboard - Surya Rental Mobil')

@section('content')
<div class="space-y-6">
    <!-- Welcome Banner -->
    <div class="bg-gradient-to-r from-amber-500 to-orange-600 rounded-2xl p-6 text-white shadow-lg relative overflow-hidden">
        <div class="absolute right-0 top-0 h-40 w-40 bg-white/10 rounded-bl-full -mr-10 -mt-10 blur-xl"></div>
        <div class="relative z-10 flex flex-col md:flex-row md:items-center md:justify-between gap-6">
            <div>
                <h1 class="text-2xl font-bold mb-2">Selamat Datang, {{ Auth::user()->name }}!</h1>
                <p class="text-amber-100 max-w-2xl">Selamat datang di Customer Portal Surya Rental Mobil. Mulai perjalanan Anda dengan mudah, lihat katalog mobil kami atau kelola pesanan Anda.</p>
            </div>
            <div class="flex items-center gap-3 bg-white/20 backdrop-blur-md px-4 py-2 rounded-2xl border border-white/20 text-white shadow-lg shrink-0">
                <div class="p-2 bg-white/20 rounded-xl">
                    <i class="fas fa-calendar-alt"></i>
                </div>
                <div>
                    <p class="text-xs text-amber-100 uppercase tracking-wider font-semibold">Hari Ini</p>
                    <p class="font-bold" id="customer-realtime-date">{{ date('d F Y') }}</p>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            function updateRealtimeDate() {
                const dateElement = document.getElementById('customer-realtime-date');
                if (dateElement) {
                    const now = new Date();
                    const options = { day: 'numeric', month: 'long', year: 'numeric' };
                    dateElement.textContent = now.toLocaleDateString('id-ID', options);
                }
            }
            
            // Update immediately
            updateRealtimeDate();
            
            // Update every minute
            setInterval(updateRealtimeDate, 60000);
        });
    </script>

    <!-- Stats Grid -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <!-- Total Pesanan -->
        <div class="bg-white/5 backdrop-blur-xl p-6 rounded-2xl shadow-xl border border-white/10 relative overflow-hidden group hover:shadow-2xl hover:shadow-blue-500/10 hover:-translate-y-1 transition-all duration-300">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-gray-400 text-sm font-medium uppercase tracking-wider">Total Pesanan</h3>
                <div class="p-3 bg-blue-500/20 rounded-xl text-blue-400 border border-blue-500/30">
                    <i class="fas fa-shopping-cart text-xl"></i>
                </div>
            </div>
            <div class="flex items-baseline">
                <h2 class="text-3xl font-bold text-white">{{ $totalPesanan }}</h2>
                <span class="ml-2 text-sm text-gray-500">Transaksi</span>
            </div>
            <a href="{{ route('customer.pesanan') }}" class="absolute inset-0"></a>
        </div>

        <!-- Menunggu Konfirmasi -->
        <div class="bg-white/5 backdrop-blur-xl p-6 rounded-2xl shadow-xl border border-white/10 relative overflow-hidden group hover:shadow-2xl hover:shadow-amber-500/10 hover:-translate-y-1 transition-all duration-300">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-gray-400 text-sm font-medium uppercase tracking-wider">Menunggu Konfirmasi</h3>
                <div class="p-3 bg-amber-500/20 rounded-xl text-amber-400 border border-amber-500/30">
                    <i class="fas fa-clock text-xl"></i>
                </div>
            </div>
            <div class="flex items-baseline">
                <h2 class="text-3xl font-bold text-white">{{ $pesananPending }}</h2>
                <span class="ml-2 text-sm text-gray-500">Pesanan</span>
            </div>
            <a href="{{ route('customer.pesanan') }}" class="absolute inset-0"></a>
        </div>

        <!-- Selesai -->
        <div class="bg-white/5 backdrop-blur-xl p-6 rounded-2xl shadow-xl border border-white/10 relative overflow-hidden group hover:shadow-2xl hover:shadow-green-500/10 hover:-translate-y-1 transition-all duration-300">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-gray-400 text-sm font-medium uppercase tracking-wider">Selesai</h3>
                <div class="p-3 bg-green-500/20 rounded-xl text-green-400 border border-green-500/30">
                    <i class="fas fa-check-circle text-xl"></i>
                </div>
            </div>
            <div class="flex items-baseline">
                <h2 class="text-3xl font-bold text-white">{{ $pesananSelesai }}</h2>
                <span class="ml-2 text-sm text-gray-500">Pesanan</span>
            </div>
            <a href="{{ route('customer.riwayat') }}" class="absolute inset-0"></a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Quick Actions -->
        <div class="lg:col-span-1 bg-white/5 backdrop-blur-xl rounded-2xl p-6 shadow-xl border border-white/10 h-full">
            <h3 class="text-lg font-bold text-white mb-6 flex items-center gap-2">
                <i class="fas fa-bolt text-amber-500"></i> Aksi Cepat
            </h3>
            <div class="space-y-3">
                <a href="{{ route('customer.pesanan.create') }}" class="flex items-center p-3 bg-gradient-to-r from-amber-500/20 to-orange-500/20 hover:from-amber-500/30 hover:to-orange-500/30 rounded-xl border border-amber-500/20 transition-all group">
                    <div class="p-2 bg-amber-500 rounded-lg mr-3 shadow-lg shadow-amber-500/20 group-hover:scale-110 transition-transform">
                        <i class="fas fa-plus text-white text-sm"></i>
                    </div>
                    <span class="font-medium text-amber-100">Buat Pesanan Baru</span>
                </a>
                
                <a href="{{ route('customer.katalog') }}" class="flex items-center p-3 bg-white/5 hover:bg-white/10 rounded-xl border border-white/5 hover:border-white/10 transition-all group">
                    <div class="p-2 bg-gray-800 rounded-lg mr-3 group-hover:scale-110 transition-transform">
                        <i class="fas fa-car text-gray-300 group-hover:text-amber-400 transition-colors"></i>
                    </div>
                    <span class="font-medium text-gray-300 group-hover:text-amber-100 transition-colors">Lihat Katalog Mobil</span>
                </a>

                <a href="{{ route('customer.riwayat') }}" class="flex items-center p-3 bg-white/5 hover:bg-white/10 rounded-xl border border-white/5 hover:border-white/10 transition-all group">
                    <div class="p-2 bg-gray-800 rounded-lg mr-3 group-hover:scale-110 transition-transform">
                        <i class="fas fa-history text-gray-300 group-hover:text-amber-400 transition-colors"></i>
                    </div>
                    <span class="font-medium text-gray-300 group-hover:text-amber-100 transition-colors">Lihat Riwayat</span>
                </a>
            </div>
        </div>

        <!-- Recent Orders -->
        <div class="lg:col-span-2 bg-white/5 backdrop-blur-xl rounded-2xl p-6 shadow-xl border border-white/10">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-lg font-bold text-white flex items-center gap-2">
                    <i class="fas fa-clock text-amber-500"></i> Pesanan Terbaru
                </h3>
                <a href="{{ route('customer.pesanan') }}" class="text-sm text-amber-400 hover:text-amber-300 font-medium">Lihat Semua</a>
            </div>

            @if($pesananTerbaru->count() > 0)
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="text-xs text-gray-400 uppercase border-b border-white/10">
                                <th class="py-3 px-4 font-semibold">No Kwitansi</th>
                                <th class="py-3 px-4 font-semibold">Tanggal</th>
                                <th class="py-3 px-4 font-semibold">Status</th>
                                <th class="py-3 px-4 font-semibold text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-white/5">
                            @foreach($pesananTerbaru as $pesanan)
                            <tr class="hover:bg-white/5 transition-colors">
                                <td class="py-3 px-4 font-medium text-white">{{ $pesanan->no_kwitansi }}</td>
                                <td class="py-3 px-4 text-gray-400">{{ $pesanan->tanggal_transaksi->format('d/m/Y') }}</td>
                                <td class="py-3 px-4">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium 
                                        @if(str_contains($pesanan->status_badge, 'success')) bg-green-500/10 text-green-400 border border-green-500/20
                                        @elseif(str_contains($pesanan->status_badge, 'warning')) bg-yellow-500/10 text-yellow-400 border border-yellow-500/20
                                        @elseif(str_contains($pesanan->status_badge, 'danger')) bg-red-500/10 text-red-400 border border-red-500/20
                                        @else bg-gray-500/10 text-gray-400 border border-gray-500/20 @endif">
                                        {{ $pesanan->status_label }}
                                    </span>
                                </td>
                                <td class="py-3 px-4 text-right">
                                    <a href="{{ route('customer.pesanan.show', $pesanan->no_kwitansi) }}" class="text-amber-400 hover:text-amber-300 font-medium text-sm">Detail</a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="text-center py-10 bg-white/5 rounded-xl border border-dashed border-white/10">
                    <div class="w-16 h-16 bg-white/5 rounded-full flex items-center justify-center mx-auto mb-4 shadow-sm text-gray-500">
                        <i class="fas fa-inbox text-2xl"></i>
                    </div>
                    <p class="text-gray-400 font-medium">Belum ada pesanan terbaru.</p>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
