@extends('layouts.modern-app')

@section('title', 'Sewa Mobil - Beranda')

@section('content')
<!-- Hero Section -->
<section class="relative bg-transparent text-white overflow-hidden pb-20 pt-24 lg:pt-32">
    <!-- Decorative Wave (Top) -->
    <div class="absolute top-0 left-0 w-full overflow-hidden leading-none opacity-10">
        <svg class="relative block w-full h-[120px] md:h-[180px]" data-name="Layer 1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1200 120" preserveAspectRatio="none">
            <path d="M321.39,56.44c58-10.79,114.16-30.13,172-41.86,82.39-16.72,168.19-17.73,250.45-.39C823.78,31,906.67,72,985.66,92.83c70.05,18.48,146.53,26.09,214.34,3V0H0V27.35A600.21,600.21,0,0,0,321.39,56.44Z" fill="#ffffff"></path>
        </svg>
    </div>
    
    <!-- Gradient Overlay handled by layout body -->
    <div class="container mx-auto px-6 relative z-10 text-center">
        <h1 class="text-4xl md:text-6xl font-extrabold mb-3 leading-tight animate-fade-in-down text-center">
            <span class="block">Sewa Mobil</span>
            <span class="block bg-clip-text text-transparent bg-gradient-to-r from-amber-400 to-orange-500">Mudah & Cepat</span>
        </h1>
        <p class="text-lg md:text-xl mb-8 text-gray-300 max-w-2xl mx-auto">
            Temukan mobil impianmu untuk perjalanan nyaman dan menyenangkan. Harga bersaing, kualitas terjamin.
        </p>
        <div class="flex flex-col md:flex-row justify-center gap-4">
            <a href="#layanan" class="bg-gradient-to-r from-amber-500 to-orange-600 text-white font-bold px-8 py-3 rounded-full shadow-lg shadow-amber-500/20 hover:shadow-amber-500/40 transform hover:-translate-y-1 transition-all border border-white/10">
                Lihat Layanan
            </a>
            <a href="{{ route('login') }}" class="bg-white/10 backdrop-blur-md border border-white/20 text-white font-bold px-8 py-3 rounded-full hover:bg-white/20 transform hover:-translate-y-1 transition-all">
                Mulai Sewa
            </a>
        </div>
    </div>
</section>

<!-- Layanan Section -->
<section class="py-20 bg-transparent" id="layanan">
    <div class="container mx-auto px-6">
        <div class="text-center mb-16">
            <h2 class="text-3xl md:text-4xl font-bold text-white mb-4">Layanan Kami</h2>
            <div class="w-20 h-1 bg-amber-500 mx-auto rounded-full"></div>
            <p class="text-gray-400 mt-4 max-w-md mx-auto">Pilih paket layanan yang sesuai dengan kebutuhan perjalanan Anda.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <!-- Card 1 -->
            <div class="bg-white/5 backdrop-blur-xl rounded-2xl p-8 shadow-xl border border-white/10 group hover:bg-white/10 transition-all duration-300">
                <div class="w-16 h-16 bg-amber-500/20 rounded-2xl flex items-center justify-center mb-6 text-amber-500 group-hover:bg-amber-500 group-hover:text-white transition-colors duration-300">
                    <i class="fas fa-calendar-day text-2xl"></i>
                </div>
                <h3 class="text-xl font-bold mb-3 text-white">Sewa Harian</h3>
                <p class="text-gray-400">Sewa mobil harian dengan harga sewa yang fleksibel. Cocok untuk liburan singkat atau keperluan bisnis.</p>
            </div>

            <!-- Card 2 -->
            <div class="bg-white/5 backdrop-blur-xl rounded-2xl p-8 shadow-xl border border-white/10 transform md:-translate-y-4 group hover:bg-white/10 transition-all duration-300">
                <div class="w-16 h-16 bg-orange-500/20 rounded-2xl flex items-center justify-center mb-6 text-orange-500 group-hover:bg-orange-500 group-hover:text-white transition-colors duration-300">
                    <i class="fas fa-user-tie text-2xl"></i>
                </div>
                <h3 class="text-xl font-bold mb-3 text-white">Sewa dengan Sopir</h3>
                <p class="text-gray-400">Nikmati perjalanan santai tanpa lelah menyetir. Sopir profesional kami siap mengantar ke tujuan.</p>
            </div>

            <!-- Card 3 -->
            <div class="bg-white/5 backdrop-blur-xl rounded-2xl p-8 shadow-xl border border-white/10 group hover:bg-white/10 transition-all duration-300">
                <div class="w-16 h-16 bg-amber-500/20 rounded-2xl flex items-center justify-center mb-6 text-amber-500 group-hover:bg-amber-500 group-hover:text-white transition-colors duration-300">
                    <i class="fas fa-calendar-alt text-2xl"></i>
                </div>
                <h3 class="text-xl font-bold mb-3 text-white">Langganan Bulanan</h3>
                <p class="text-gray-400">Solusi hemat untuk kebutuhan jangka panjang. Paket spesial untuk perusahaan atau pribadi.</p>
            </div>
        </div>
    </div>
</section>

<!-- Car Catalog Section -->
<section class="py-20 bg-transparent" id="katalog" x-data="{ showCarModal: false }">
    <div class="container mx-auto px-6">
        <div class="text-center mb-16">
            <h2 class="text-3xl md:text-4xl font-bold text-white mb-4">Armada Pilihan</h2>
            <div class="w-20 h-1 bg-amber-500 mx-auto rounded-full"></div>
            <p class="text-gray-400 mt-4 max-w-md mx-auto">Berbagai pilihan mobil berkualitas untuk kenyamanan perjalanan Anda.</p>
        </div>

        <!-- Show only 6 cars -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($mobils->take(6) as $mobil)
            <div class="group bg-white/5 backdrop-blur-xl rounded-2xl shadow-xl border border-white/10 overflow-hidden hover:shadow-2xl hover:shadow-amber-500/10 hover:-translate-y-2 transition-all duration-300">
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
        
        <!-- See All Button -->
        @if($mobils->count() > 6)
        <div class="text-center mt-12">
            <button @click="showCarModal = true" class="inline-flex items-center gap-2 px-8 py-3 bg-gradient-to-r from-amber-500 to-orange-600 text-white font-bold rounded-full shadow-lg shadow-amber-500/20 hover:shadow-amber-500/40 transform hover:-translate-y-1 transition-all">
                <span>Lihat Semua Mobil</span>
                <i class="fas fa-arrow-right"></i>
            </button>
        </div>
        @endif
    </div>

    <!-- Car Modal (All Cars) -->
    <div x-show="showCarModal" 
         x-cloak
         style="display: none;" 
         class="fixed inset-0 z-50 overflow-y-auto" 
         aria-labelledby="modal-title" 
         role="dialog" 
         aria-modal="true">
        <div class="flex items-center justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:p-0">
            <!-- Backdrop -->
            <div x-show="showCarModal"
                 x-transition:enter="ease-out duration-300"
                 x-transition:enter-start="opacity-0"
                 x-transition:enter-end="opacity-100"
                 x-transition:leave="ease-in duration-200"
                 x-transition:leave-start="opacity-100"
                 x-transition:leave-end="opacity-0"
                 @click="showCarModal = false"
                 class="fixed inset-0 bg-black/80 transition-opacity" 
                 aria-hidden="true"></div>

            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

            <div x-show="showCarModal" 
                 x-transition:enter="ease-out duration-300" 
                 x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" 
                 x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                 x-transition:leave="ease-in duration-200"
                 x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
                 x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" 
                 class="inline-block align-middle bg-gray-900 border border-white/10 rounded-xl text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:max-w-4xl w-full relative z-50">
                <div class="bg-gray-900 px-4 pt-5 pb-4 sm:p-6">
                    <div class="flex justify-between items-center mb-6">
                        <h3 class="text-lg leading-6 font-bold text-white" id="modal-title">Semua Mobil Tersedia</h3>
                        <button type="button" @click="showCarModal = false" class="text-gray-400 hover:text-white">
                            <i class="fas fa-times text-xl"></i>
                        </button>
                    </div>
                    
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 max-h-[60vh] overflow-y-auto p-1 custom-scrollbar">
                        @foreach($mobils as $mobil)
                        <div class="group bg-white/5 backdrop-blur-xl rounded-2xl shadow-xl border border-white/10 overflow-hidden hover:shadow-2xl hover:shadow-amber-500/10 hover:-translate-y-2 transition-all duration-300">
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
                            
                            <div class="p-6">
                                <div class="mb-3">
                                    <h3 class="text-lg font-bold text-white mb-2">{{ $mobil->merk_mobil }}</h3>
                                    <div class="flex flex-wrap items-center gap-2 mb-3">
                                        <span class="bg-white/10 px-2 py-1 rounded border border-white/5 text-xs text-gray-400"><i class="fas fa-gas-pump mr-1 text-amber-500"></i> {{ $mobil->bahan_bakar ?? 'Bensin' }}</span>
                                        <span class="bg-white/10 px-2 py-1 rounded border border-white/5 text-xs text-gray-400"><i class="fas fa-cog mr-1 text-amber-500"></i> {{ $mobil->transmisi ?? 'Automatic' }}</span>
                                    </div>
                                    <div>
                                        <p class="text-amber-400 font-bold text-xl">Rp {{ number_format($mobil->harga_sewa, 0, ',', '.') }}</p>
                                        <span class="text-xs text-gray-500">/ hari</span>
                                    </div>
                                </div>
                                
                                <div class="border-t border-white/10 pt-4">
                                    <a href="{{ route('customer.pesanan.create', ['mobil' => $mobil->no_polisi]) }}" class="inline-flex items-center justify-center px-4 py-2 bg-gradient-to-r from-amber-500 to-orange-600 text-white rounded-xl text-sm font-bold shadow-md hover:shadow-lg w-full">
                                        <i class="fas fa-car mr-2"></i> Sewa Sekarang
                                    </a>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Call to Action / Contact -->
<section class="py-20 relative overflow-hidden" id="contact">
    <!-- Overlay handled by layout -->
    
    <div class="container mx-auto px-6 relative z-10 text-center">
        <h2 class="text-3xl md:text-4xl font-bold text-white mb-8">Siap untuk Memulai Perjalanan?</h2>
        <p class="text-gray-400 mb-10 max-w-xl mx-auto">Kami siap melayani kebutuhan transportasi Anda 24/7. Hubungi kami untuk informasi lebih lanjut atau pemesanan.</p>
        
        <div class="inline-flex flex-col md:flex-row gap-6 bg-white/5 backdrop-blur-xl p-6 rounded-2xl border border-white/10 shadow-2xl">
            <div class="flex items-center gap-4 text-left">
                <div class="w-12 h-12 rounded-full bg-amber-500/20 border border-amber-500/30 flex items-center justify-center text-amber-500 text-xl">
                    <i class="fas fa-envelope"></i>
                </div>
                <div>
                    <p class="text-xs text-gray-500 uppercase tracking-wider">Email Kami</p>
                    <a href="mailto:suryarentalmobil@gmail.com" class="text-white hover:text-amber-400 font-semibold transition-colors">suryarentalmobil@gmail.com</a>
                </div>
            </div>
            
            <div class="hidden md:block w-px bg-white/10 h-12 self-center"></div>

            <div class="flex items-center gap-4 text-left">
                <div class="w-12 h-12 rounded-full bg-green-500/20 border border-green-500/30 flex items-center justify-center text-green-500 text-xl">
                    <i class="fab fa-whatsapp"></i>
                </div>
                <div>
                    <p class="text-xs text-gray-500 uppercase tracking-wider">WhatsApp</p>
                    <p class="text-white font-semibold">0812-3456-7890</p>
                </div>
            </div>
        </div>
        
        <div class="mt-12">
            <a href="{{ route('login') }}" class="inline-block bg-gradient-to-r from-amber-500 to-orange-600 text-white font-bold px-8 py-3 rounded-full shadow-lg shadow-amber-500/20 hover:shadow-amber-500/40 transform hover:-translate-y-1 transition-all">
                Pesan Sekarang
            </a>
        </div>
    </div>
</section>
@endsection
