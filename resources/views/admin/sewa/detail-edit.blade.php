@extends('layouts.modern-dashboard')

@section('title', 'Ubah Detail Penyewaan - Surya Rental Mobil')

@section('content')
<div class="max-w-3xl mx-auto" x-data="{
    showCarModal: false,
    selectedCar: { noPolisi: '{{ old('no_polisi', $detailPenyewaan->no_polisi) }}', merk: '{{ $detailPenyewaan->mobil->merk_mobil }}' },
    selectCar(noPolisi, merk) {
        this.selectedCar = { noPolisi, merk };
        document.getElementById('no_polisi_input').value = noPolisi;
        this.showCarModal = false;
    }
}">
    <!-- Page Header -->
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-white">Ubah Detail Penyewaan</h1>
        <div class="flex items-center gap-2 text-sm text-gray-400 mt-1">
            <a href="{{ route('admin.dashboard') }}" class="hover:text-amber-400">Dashboard</a>
            <span>/</span>
            <a href="{{ route('sewa.index') }}" class="hover:text-amber-400">Sewa</a>
            <span>/</span>
            <a href="{{ route('sewa.detail', $detailPenyewaan->no_kwitansi) }}" class="hover:text-amber-400">Detail</a>
            <span>/</span>
            <span class="text-white">Ubah</span>
        </div>
    </div>

    <!-- Form Card -->
    <div class="bg-white/5 backdrop-blur-xl rounded-2xl shadow-xl border border-white/10 overflow-hidden">
        <div class="p-6 border-b border-white/10 bg-white/5">
            <h3 class="text-lg font-bold text-white flex items-center gap-2">
                <i class="fas fa-edit text-amber-400"></i> Form Ubah Detail Penyewaan
            </h3>
        </div>
        
        <form action="{{ route('detail-penyewaan.update', $detailPenyewaan->id) }}" method="POST" class="p-6 space-y-6">
            @csrf
            @method('PUT')
            
            <div>
                <label class="block text-sm font-medium text-gray-300 mb-1">No Kwitansi</label>
                <input type="text" class="input-field w-full bg-white/5 text-gray-500 cursor-not-allowed" value="{{ $detailPenyewaan->no_kwitansi }}" readonly>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-300 mb-1">Pilih Mobil <span class="text-red-500">*</span></label>
                <input type="hidden" name="no_polisi" id="no_polisi_input" value="{{ old('no_polisi', $detailPenyewaan->no_polisi) }}" required>
                
                <!-- Selected Car Display -->
                <div class="bg-white/5 border border-white/10 rounded-xl p-4">
                    <span class="text-white font-medium" x-text="selectedCar.merk"></span>
                    <button type="button" @click="showCarModal = true" class="ml-2 text-xs text-amber-400 hover:text-amber-300">
                        <i class="fas fa-edit"></i> Ganti
                    </button>
                </div>
                @error('no_polisi')
                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="waktu_sewa" class="block text-sm font-medium text-gray-300 mb-1">Waktu Sewa (hari) <span class="text-red-500">*</span></label>
                <input type="number" name="waktu_sewa" id="waktu_sewa" class="input-field w-full @error('waktu_sewa') border-red-500 @enderror" 
                       min="1" value="{{ old('waktu_sewa', $detailPenyewaan->waktu_sewa) }}" required>
                @error('waktu_sewa')
                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="tanggal_pinjam" class="block text-sm font-medium text-gray-300 mb-1">Tanggal Pinjam <span class="text-red-500">*</span></label>
                    <input type="date" name="tanggal_pinjam" id="tanggal_pinjam" class="input-field w-full @error('tanggal_pinjam') border-red-500 @enderror" 
                           value="{{ old('tanggal_pinjam', $detailPenyewaan->tanggal_pinjam->format('Y-m-d')) }}" required style="color-scheme: dark;">
                    @error('tanggal_pinjam')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label for="tanggal_kembali" class="block text-sm font-medium text-gray-300 mb-1">Tanggal Kembali <span class="text-red-500">*</span></label>
                    <input type="date" name="tanggal_kembali" id="tanggal_kembali" class="input-field w-full @error('tanggal_kembali') border-red-500 @enderror" 
                           value="{{ old('tanggal_kembali', $detailPenyewaan->tanggal_kembali->format('Y-m-d')) }}" required style="color-scheme: dark;">
                    @error('tanggal_kembali')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <input type="hidden" name="jam_sewa" value="{{ old('jam_sewa', $detailPenyewaan->jam_sewa) }}">
            <input type="hidden" name="jam_kembali" value="{{ old('jam_kembali', $detailPenyewaan->jam_kembali) }}">

            <div class="flex justify-end gap-3 pt-6 border-t border-white/10">
                <a href="{{ route('sewa.detail', $detailPenyewaan->no_kwitansi) }}" class="px-5 py-2.5 bg-white/10 border border-white/10 rounded-xl text-gray-300 font-medium hover:bg-white/20 transition-colors flex items-center gap-2">
                    <i class="fas fa-arrow-left"></i> Kembali
                </a>
                <button type="submit" class="btn-primary shadow-md hover:shadow-lg transform hover:-translate-y-0.5 transition-all flex items-center gap-2">
                    <i class="fas fa-save"></i> Simpan Perubahan
                </button>
            </div>
        </form>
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
                        @foreach($mobils as $mobil)
                        <div class="group bg-white/5 backdrop-blur-xl rounded-2xl shadow-xl border border-white/10 overflow-hidden hover:shadow-2xl hover:shadow-amber-500/10 hover:-translate-y-2 transition-all duration-300 cursor-pointer"
                             @click="selectCar('{{ $mobil->no_polisi }}', '{{ $mobil->merk_mobil }}')">
                            <div class="relative h-48 bg-gradient-to-br from-gray-800 to-gray-900 overflow-hidden">
                                @if($mobil->gambar)
                                    <img src="{{ asset($mobil->gambar) }}" alt="{{ $mobil->merk_mobil }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                                @else
                                    <div class="w-full h-full flex items-center justify-center">
                                        <i class="fas fa-car text-6xl text-gray-600"></i>
                                    </div>
                                @endif
                                <div class="absolute top-3 right-3">
                                    <span class="px-2 py-1 text-xs font-bold bg-green-500 text-white rounded-full">Tersedia</span>
                                </div>
                            </div>
                            <div class="p-4">
                                <h3 class="font-bold text-white text-lg mb-2">{{ $mobil->merk_mobil }}</h3>
                                <div class="flex items-center justify-between">
                                    <span class="text-green-400 font-bold text-lg">Rp {{ number_format($mobil->harga_sewa, 0, ',', '.') }}</span>
                                    <span class="text-gray-400 text-sm">/hari</span>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
