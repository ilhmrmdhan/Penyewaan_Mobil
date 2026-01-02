@extends('layouts.modern-dashboard')

@section('title', 'Buat Pesanan - Surya Rental Mobil')

@section('content')
<div class="max-w-4xl mx-auto" 
     x-data="{ 
        selectedCar: null, 
        carPrice: 0,
        days: 1,
        startDate: new Date().toISOString().slice(0, 10),
        endDate: new Date().toISOString().slice(0, 10),
        showCarModal: false,
        totalPrice() {
            return this.carPrice * this.days;
        },
        formatPrice(amount) {
            return 'Rp ' + new Intl.NumberFormat('id-ID').format(amount);
        },
        updateEndDate() {
            let start = new Date(this.startDate);
            start.setDate(start.getDate() + parseInt(this.days));
            this.endDate = start.toISOString().slice(0, 10);
        },
        selectCar(noPolisi, merk, harga, gambar) {
            this.selectedCar = { noPolisi, merk, harga, gambar };
            this.carPrice = parseInt(harga);
            this.showCarModal = false;
            // Update hidden input
            document.getElementById('no_polisi_input').value = noPolisi;
        },
        init() {
            // Initial calculation
            this.updateEndDate();
            
            // Check if there's a pre-selected car from catalog/landing
            @if(isset($selectedMobil) && $selectedMobil)
                this.selectCar(
                    '{{ $selectedMobil->no_polisi }}',
                    '{{ $selectedMobil->merk_mobil }}',
                    '{{ $selectedMobil->harga_sewa }}',
                    '{{ $selectedMobil->gambar ? asset($selectedMobil->gambar) : '' }}'
                );
            @endif
        }
     }"
     x-init="init()">
     
    <!-- Page Header -->
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-white">Buat Pesanan</h1>
        <div class="flex items-center gap-2 text-sm text-gray-400 mt-1">
            <a href="{{ route('customer.dashboard') }}" class="hover:text-amber-400">Dashboard</a>
            <span>/</span>
            <a href="{{ route('customer.pesanan') }}" class="hover:text-amber-400">Pesanan</a>
            <span>/</span>
            <span class="text-white">Buat Baru</span>
        </div>
    </div>

    <!-- Form & Layout -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Main Form -->
        <div class="col-span-1 lg:col-span-2">
            <div class="bg-white/5 backdrop-blur-xl rounded-2xl shadow-xl border border-white/10 overflow-hidden">
                <div class="p-6 border-b border-white/10 bg-white/5">
                    <h3 class="text-lg font-bold text-white flex items-center gap-2">
                        <i class="fas fa-edit text-amber-500"></i> Detail Pesanan
                    </h3>
                </div>
                
                <form action="{{ route('customer.pesanan.store') }}" method="POST" class="p-6 space-y-6">
                    @csrf
                    
                    @if($errors->any())
                    <div class="bg-red-50 border border-red-200 text-red-600 p-4 rounded-xl text-sm">
                        <ul class="list-disc list-inside">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                    @endif

                    <!-- Car Selection Section -->
                    <div>
                        <label class="block text-sm font-medium text-gray-300 mb-2">Mobil Pilihan <span class="text-red-500">*</span></label>
                        <input type="hidden" name="no_polisi" id="no_polisi_input" required>
                        
                        <!-- Empty State -->
                        <div x-show="!selectedCar" class="border-2 border-dashed border-white/20 rounded-xl p-8 text-center bg-white/5 hover:border-amber-500 hover:bg-white/10 transition-all cursor-pointer group" @click="showCarModal = true">
                            <div class="w-16 h-16 bg-white/10 rounded-full flex items-center justify-center mx-auto mb-3 shadow-sm group-hover:scale-110 transition-transform border border-white/10">
                                <i class="fas fa-car text-3xl text-gray-400 group-hover:text-amber-500"></i>
                            </div>
                            <h4 class="font-bold text-white mb-1">Pilih Mobil</h4>
                            <p class="text-sm text-gray-400">Klik di sini untuk memilih mobil yang ingin disewa</p>
                        </div>

                        <!-- Selected State -->
                        <div x-show="selectedCar" style="display: none;" class="bg-white/10 border-2 border-amber-500/30 rounded-xl p-4 flex flex-col sm:flex-row gap-4 items-center relative overflow-hidden shadow-sm">
                            <div class="absolute top-0 right-0 bg-amber-500 text-white text-xs font-bold px-2 py-1 rounded-bl-lg">TERPILIH</div>
                            <div class="w-full sm:w-32 h-24 bg-black/20 rounded-lg overflow-hidden flex-shrink-0 border border-white/10">
                                <template x-if="selectedCar && selectedCar.gambar">
                                    <img :src="selectedCar.gambar" class="w-full h-full object-cover">
                                </template>
                                <template x-if="selectedCar && !selectedCar.gambar">
                                    <div class="w-full h-full flex items-center justify-center text-gray-400">
                                        <i class="fas fa-car text-2xl"></i>
                                    </div>
                                </template>
                            </div>
                            <div class="flex-1 text-center sm:text-left">
                                <h4 class="font-bold text-lg text-white" x-text="selectedCar ? selectedCar.merk : ''"></h4>
                                <p class="text-amber-400 font-bold" x-text="selectedCar ? formatPrice(selectedCar.harga) + ' / hari' : ''"></p>
                            </div>
                            <button type="button" @click="showCarModal = true" class="px-4 py-2 bg-white/10 text-gray-300 rounded-lg text-sm font-medium hover:bg-amber-500/20 hover:text-amber-400 transition-colors border border-white/10">
                                Ganti
                            </button>
                        </div>
                    </div>

                    <!-- Rental Details -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-300 mb-1">Durasi Sewa (Hari) <span class="text-red-500">*</span></label>
                            <input type="number" name="waktu_sewa" x-model="days" @input="updateEndDate()" min="1" class="input-field w-full" required>
                        </div>
                        <div>
                            <!-- Empty spacer -->
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-300 mb-1">Tanggal Pinjam <span class="text-red-500">*</span></label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <i class="fas fa-calendar-alt text-amber-500"></i>
                                </div>
                                <input type="date" name="tanggal_pinjam" x-model="startDate" @change="updateEndDate()" min="{{ date('Y-m-d') }}" class="input-field w-full pl-10 appearance-none" required style="color-scheme: dark;">
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-300 mb-1">Tanggal Kembali</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <i class="fas fa-calendar-alt text-gray-500"></i>
                                </div>
                                <input type="date" name="tanggal_kembali" x-model="endDate" class="input-field w-full pl-10 bg-white/5 text-gray-400 cursor-not-allowed appearance-none" readonly required style="color-scheme: dark;">
                            </div>
                        </div>
                    </div>

                    <div class="pt-6 border-t border-white/10 flex justify-between items-center">
                        <a href="{{ route('customer.pesanan') }}" class="px-4 py-2 bg-white/10 border border-white/10 rounded-lg text-gray-300 font-medium hover:bg-white/5 transition-colors flex items-center gap-2">
                            <i class="fas fa-arrow-left"></i> Kembali
                        </a>
                        <button type="submit" :disabled="!selectedCar" class="px-6 py-3 bg-gradient-to-r from-amber-500 to-orange-600 text-white rounded-xl font-bold shadow-md hover:shadow-lg transform hover:-translate-y-0.5 transition-all disabled:opacity-50 disabled:cursor-not-allowed">
                            Buat Pesanan
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Summary & Estimate -->
        <div class="col-span-1">
            <div class="bg-white/5 backdrop-blur-xl rounded-2xl shadow-xl border border-white/10 overflow-hidden sticky top-6">
                <div class="p-4 border-b border-white/10 bg-white/5">
                    <h3 class="text-lg font-bold text-white flex items-center gap-2">
                        <i class="fas fa-calculator text-amber-500"></i> Estimasi Biaya
                    </h3>
                </div>
                <div class="p-6 space-y-4">
                    <div class="flex justify-between items-center text-sm">
                        <span class="text-gray-400">Harga Sewa</span>
                        <span class="font-medium text-white" x-text="formatPrice(carPrice)">Rp 0</span>
                    </div>
                    <div class="flex justify-between items-center text-sm">
                        <span class="text-gray-400">Durasi</span>
                        <span class="font-medium text-white"><span x-text="days">1</span> Hari</span>
                    </div>
                    <div class="border-t border-dashed border-white/10 my-4"></div>
                    <div class="flex justify-between items-center">
                        <span class="font-bold text-white">Total</span>
                        <span class="font-bold text-xl text-green-400" x-text="formatPrice(totalPrice())">Rp 0</span>
                    </div>
                    
                    <div x-show="!selectedCar" class="mt-4 p-3 bg-blue-500/10 text-blue-400 text-sm rounded-lg flex items-start gap-2 border border-blue-500/20">
                        <i class="fas fa-info-circle mt-0.5"></i>
                        <p>Silakan pilih mobil terlebih dahulu untuk melihat estimasi biaya.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Car Selection Modal -->
    <div x-show="showCarModal" 
         x-cloak
         style="display: none;" 
         class="fixed inset-0 z-50 overflow-y-auto" 
         aria-labelledby="modal-title" 
         role="dialog" 
         aria-modal="true">
        <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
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
                 class="inline-block align-bottom bg-gray-900 border border-white/10 rounded-xl text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-4xl w-full relative z-50">
                <div class="bg-gray-900 px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                    <div class="flex justify-between items-center mb-6">
                        <h3 class="text-lg leading-6 font-bold text-white" id="modal-title">Pilih Mobil Tersedia</h3>
                        <button type="button" @click="showCarModal = false" class="text-gray-400 hover:text-white">
                            <i class="fas fa-times text-xl"></i>
                        </button>
                    </div>
                    
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 max-h-[60vh] overflow-y-auto p-1 custom-scrollbar">
                        @forelse($mobils as $mobil)
                        <div class="group bg-white/5 backdrop-blur-xl rounded-2xl shadow-xl border border-white/10 overflow-hidden hover:shadow-2xl hover:shadow-amber-500/10 hover:-translate-y-2 transition-all duration-300 cursor-pointer"
                             @click="selectCar('{{ $mobil->no_polisi }}', '{{ $mobil->merk_mobil }}', '{{ $mobil->harga_sewa }}', '{{ $mobil->gambar ? asset($mobil->gambar) : '' }}')">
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
                                    <span class="inline-flex items-center justify-center px-3 py-1.5 bg-green-500/10 border border-green-500/20 rounded-full text-sm text-green-400 font-medium shadow-sm w-full">
                                        <i class="fas fa-check-circle mr-1.5"></i> Klik untuk Pilih
                                    </span>
                                </div>
                            </div>
                        </div>
                        @empty
                        <div class="col-span-full py-12 text-center text-gray-400 bg-white/5 rounded-xl border border-dashed border-white/20">
                            <div class="w-16 h-16 bg-white/5 rounded-full flex items-center justify-center mx-auto mb-3">
                                <i class="fas fa-car-crash text-2xl text-gray-500"></i>
                            </div>
                            <p class="font-medium">Tidak ada mobil yang tersedia saat ini.</p>
                            <p class="text-sm mt-1">Silakan coba lagi nanti atau pilih tanggal lain.</p>
                        </div>
                        @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
