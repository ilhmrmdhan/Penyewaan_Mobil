@extends('layouts.modern-dashboard')

@section('title', 'Katalog Mobil - Surya Rental Mobil')

@section('content')
<div class="space-y-6">
    <!-- Page Header -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-white">Katalog Mobil</h1>
            <p class="text-gray-400 text-sm">Pilih mobil terbaik untuk perjalanan Anda.</p>
        </div>
        <div class="mt-4 md:mt-0">
            <nav class="flex" aria-label="Breadcrumb">
                <ol class="inline-flex items-center space-x-1 md:space-x-3">
                    <li class="inline-flex items-center">
                        <a href="{{ route('customer.dashboard') }}" class="inline-flex items-center text-sm font-medium text-gray-400 hover:text-amber-500">
                            <i class="fas fa-home mr-2"></i> Dashboard
                        </a>
                    </li>
                    <li>
                        <div class="flex items-center">
                            <i class="fas fa-chevron-right text-gray-600"></i>
                            <span class="ml-1 text-sm font-medium text-gray-500 md:ml-2">Katalog</span>
                        </div>
                    </li>
                </ol>
            </nav>
        </div>
    </div>

    <!-- Car Grid -->
    @if($mobils->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($mobils as $mobil)
            <div class="group bg-white/5 backdrop-blur-xl rounded-2xl shadow-xl border border-white/10 overflow-hidden hover:shadow-2xl hover:shadow-amber-500/10 hover:-translate-y-2 transition-all duration-300">
                <!-- Image -->
                <div class="relative h-48 bg-black/40 overflow-hidden">
                    @if($mobil->gambar)
                        <img src="{{ asset($mobil->gambar) }}" alt="{{ $mobil->merk_mobil }}" class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-500">
                    @else
                        <div class="w-full h-full flex items-center justify-center text-gray-600 bg-white/5">
                            <i class="fas fa-car text-4xl"></i>
                        </div>
                    @endif
                    <div class="absolute inset-0 bg-gradient-to-t from-black via-transparent to-transparent opacity-60"></div>
                </div>
                
                <!-- Content -->
                <div class="p-6">
                    <div class="flex justify-between items-start mb-4">
                        <div class="space-y-2">
                            <h3 class="text-xl font-bold text-white leading-tight">{{ $mobil->merk_mobil }}</h3>
                            <div class="flex flex-wrap items-center gap-3">
                                <span class="flex items-center gap-1.5 text-xs text-gray-400 bg-white/5 px-2.5 py-1 rounded-lg border border-white/5">
                                    <i class="fas fa-gas-pump text-amber-500"></i> {{ $mobil->bahan_bakar ?? 'Bensin' }}
                                </span>
                                <span class="flex items-center gap-1.5 text-xs text-gray-400 bg-white/5 px-2.5 py-1 rounded-lg border border-white/5">
                                    <i class="fas fa-cog text-amber-500"></i> {{ $mobil->transmisi ?? 'Automatic' }}
                                </span>
                            </div>
                        </div>
                        <div class="text-right pl-4">
                            <p class="text-amber-400 font-bold text-lg whitespace-nowrap">Rp {{ number_format($mobil->harga_sewa, 0, ',', '.') }}</p>
                            <span class="text-xs text-gray-500 font-medium">/ hari</span>
                        </div>
                    </div>
                    
                    <div class="border-t border-white/10 pt-4 flex flex-col sm:flex-row items-center justify-between gap-4">
                        <span class="inline-flex items-center justify-center px-3 py-1.5 bg-green-500/10 border border-green-500/20 rounded-full text-xs font-semibold text-green-400 w-full sm:w-auto">
                            <i class="fas fa-check-circle mr-1.5"></i> Tersedia
                        </span>
                        <a href="{{ route('customer.pesanan.create', ['mobil' => $mobil->no_polisi]) }}" class="w-full sm:w-auto px-6 py-2 bg-gradient-to-r from-amber-500 to-orange-600 text-white text-sm font-bold rounded-xl shadow-lg shadow-amber-500/20 hover:shadow-amber-500/40 hover:-translate-y-0.5 transition-all text-center">
                            Sewa Sekarang
                        </a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    @else
        <div class="text-center py-16 bg-white/5 rounded-2xl border border-dashed border-white/10 backdrop-blur-sm">
            <div class="w-20 h-20 bg-white/5 rounded-full flex items-center justify-center mx-auto mb-6">
                <i class="fas fa-car text-3xl text-gray-500"></i>
            </div>
            <h3 class="text-lg font-medium text-white mb-2">Belum ada mobil tersedia</h3>
            <p class="text-gray-400">Silakan cek kembali nanti atau hubungi admin.</p>
        </div>
    @endif
</div>
@endsection
