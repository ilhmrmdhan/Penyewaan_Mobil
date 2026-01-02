@extends('layouts.modern-dashboard')

@section('title', 'Ubah Sewa - Surya Rental Mobil')

@section('content')
<div class="max-w-3xl mx-auto">
    <!-- Page Header -->
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-white">Ubah Sewa</h1>
        <div class="flex items-center gap-2 text-sm text-gray-400 mt-1">
            <a href="{{ route('admin.dashboard') }}" class="hover:text-amber-400">Dashboard</a>
            <span>/</span>
            <a href="{{ route('sewa.index') }}" class="hover:text-amber-400">Sewa</a>
            <span>/</span>
            <span class="text-white">Ubah</span>
        </div>
    </div>

    <!-- Form Card -->
    <div class="bg-white/5 backdrop-blur-xl rounded-2xl shadow-xl border border-white/10 overflow-hidden">
        <div class="p-6 border-b border-white/10 bg-white/5">
            <h3 class="text-lg font-bold text-white flex items-center gap-2">
                <i class="fas fa-file-invoice text-amber-400"></i> Form Ubah Sewa
            </h3>
        </div>
        
        <form action="{{ route('sewa.update', $sewa->no_kwitansi) }}" method="POST" class="p-6 space-y-6">
            @csrf
            @method('PUT')
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- No Kwitansi (Readonly) -->
                <div>
                    <label for="no_kwitansi" class="block text-sm font-medium text-gray-300 mb-1">No Kwitansi</label>
                    <input type="text" id="no_kwitansi" class="input-field w-full bg-white/5 text-gray-500 cursor-not-allowed" 
                           value="{{ $sewa->no_kwitansi }}" readonly>
                </div>

                <!-- Nama Customer -->
                <div>
                    <label for="user_id" class="block text-sm font-medium text-gray-300 mb-1">Nama Customer <span class="text-red-400">*</span></label>
                    <select name="user_id" id="user_id" class="input-field w-full @error('user_id') border-red-500 @enderror" required>
                        <option disabled value="">--- Pilih Customer ---</option>
                        @foreach($users as $user)
                            <option value="{{ $user->id }}" class="bg-gray-900 text-white" {{ old('user_id', $sewa->user_id) == $user->id ? 'selected' : '' }}>
                                {{ $user->name }} ({{ $user->email }})
                            </option>
                        @endforeach
                    </select>
                    @error('user_id')
                        <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Tanggal Transaksi -->
                <div>
                    <label for="tanggal_transaksi" class="block text-sm font-medium text-gray-300 mb-1">Tanggal Transaksi <span class="text-red-400">*</span></label>
                    <input type="date" name="tanggal_transaksi" id="tanggal_transaksi" class="input-field w-full @error('tanggal_transaksi') border-red-500 @enderror" 
                           value="{{ old('tanggal_transaksi', $sewa->tanggal_transaksi->format('Y-m-d')) }}" required>
                    @error('tanggal_transaksi')
                        <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Keterangan -->
                <div>
                    <label for="keterangan" class="block text-sm font-medium text-gray-300 mb-1">Keterangan</label>
                    <select name="keterangan" id="keterangan" class="input-field w-full">
                        <option disabled value="" class="bg-gray-900 text-white">--- Pilih ---</option>
                        <option value="Penyewaan Mobil" class="bg-gray-900 text-white" {{ old('keterangan', $sewa->keterangan) == 'Penyewaan Mobil' ? 'selected' : '' }}>Penyewaan Mobil</option>
                    </select>
                </div>
            </div>

            <div class="flex justify-end gap-3 pt-6 border-t border-white/10">
                <a href="{{ route('sewa.index') }}" class="btn-secondary transition-colors">
                    Batal
                </a>
                <button type="submit" class="btn-primary">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
