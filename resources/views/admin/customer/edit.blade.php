@extends('layouts.modern-dashboard')

@section('title', 'Ubah Pelanggan - Surya Rental Mobil')

@section('content')
<div class="max-w-3xl mx-auto">
    <!-- Page Header -->
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-white">Ubah Pelanggan</h1>
        <div class="flex items-center gap-2 text-sm text-gray-400 mt-1">
            <a href="{{ route('admin.dashboard') }}" class="hover:text-amber-400">Dashboard</a>
            <span>/</span>
            <a href="{{ route('customer.index') }}" class="hover:text-amber-400">Pelanggan</a>
            <span>/</span>
            <span class="text-white">Ubah</span>
        </div>
    </div>

    <!-- Form Card -->
    <div class="bg-white/5 backdrop-blur-xl rounded-2xl shadow-xl border border-white/10 overflow-hidden">
        <div class="p-6 border-b border-white/10 bg-white/5">
            <h3 class="text-lg font-bold text-white flex items-center gap-2">
                <i class="fas fa-user-edit text-amber-400"></i> Form Ubah Pelanggan
            </h3>
        </div>
        
        <form action="{{ route('customer.update', $customer->id) }}" method="POST" class="p-6 space-y-6">
            @csrf
            @method('PUT')
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- ID (Readonly) -->
                <div>
                    <label for="id" class="block text-sm font-medium text-gray-300 mb-1">ID Pelanggan</label>
                    <input type="text" id="id" class="input-field w-full bg-white/5 text-gray-500 cursor-not-allowed" value="{{ $customer->id }}" readonly>
                </div>

                <!-- Nama -->
                <div class="md:col-span-2">
                    <label for="name" class="block text-sm font-medium text-gray-300 mb-1">Nama Lengkap <span class="text-red-500">*</span></label>
                    <input type="text" name="name" id="name" class="input-field w-full @error('name') border-red-500 @enderror" 
                           placeholder="Masukkan nama pelanggan" value="{{ old('name', $customer->name) }}" required>
                    @error('name')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Email -->
                <div>
                    <label for="email" class="block text-sm font-medium text-gray-300 mb-1">Email <span class="text-red-500">*</span></label>
                    <input type="email" name="email" id="email" class="input-field w-full @error('email') border-red-500 @enderror" 
                           placeholder="Masukkan email" value="{{ old('email', $customer->email) }}" required>
                    @error('email')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <!-- No HP -->
                <div>
                    <label for="no_hp" class="block text-sm font-medium text-gray-300 mb-1">No HP <span class="text-red-500">*</span></label>
                    <input type="text" name="no_hp" id="no_hp" class="input-field w-full @error('no_hp') border-red-500 @enderror" 
                           placeholder="Masukkan nomor HP" value="{{ old('no_hp', $customer->no_hp) }}" required>
                    @error('no_hp')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Password -->
                <div class="md:col-span-2">
                    <label for="password" class="block text-sm font-medium text-gray-300 mb-1">Password <span class="text-xs text-gray-400 font-normal">(Kosongkan jika tidak ingin mengubah)</span></label>
                    <input type="password" name="password" id="password" class="input-field w-full @error('password') border-red-500 @enderror" 
                           placeholder="Masukkan password baru">
                    @error('password')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="flex justify-end gap-3 pt-6 border-t border-white/10">
                <a href="{{ route('customer.index') }}" class="px-5 py-2.5 bg-white/10 border border-white/10 rounded-xl text-gray-300 font-medium hover:bg-white/20 transition-colors">
                    Batal
                </a>
                <button type="submit" class="btn-primary shadow-md hover:shadow-lg transform hover:-translate-y-0.5 transition-all">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
