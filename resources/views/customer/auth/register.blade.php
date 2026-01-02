@extends('layouts.modern-auth')

@section('title', 'Daftar - Surya Rental Mobil')

@section('content')
<div class="bg-white/10 backdrop-blur-xl border border-white/20 rounded-3xl p-8 shadow-2xl relative overflow-hidden group">
    <!-- Back Arrow -->
    <a href="{{ route('landing') }}" class="absolute top-6 left-6 w-10 h-10 rounded-full bg-white/10 border border-white/10 flex items-center justify-center text-white hover:text-white hover:bg-white/20 hover:border-amber-500/50 transition-all duration-300 group shadow-lg">
        <i class="fas fa-arrow-left group-hover:-translate-x-0.5 transition-transform"></i>
    </a>
    

    
    <!-- Header -->
    <div class="text-center mb-8">
        <h2 class="text-3xl font-bold text-white tracking-tight">Buat Akun Baru</h2>
        <p class="text-gray-400 text-sm mt-2">Bergabunglah dengan kami untuk kemudahan sewa mobil.</p>
    </div>

    <!-- Error Alert -->
    @if($errors->any())
        <div class="bg-red-500/10 border border-red-500/20 rounded-xl p-4 mb-6 flex items-start gap-3 animate-pulse">
            <i class="fas fa-exclamation-circle text-red-400 mt-0.5"></i>
            <div>
                <h3 class="text-sm font-bold text-red-400">Gagal Mendaftar</h3>
                <ul class="text-xs text-red-200 mt-1 list-disc list-inside">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    <form action="{{ route('customer.register') }}" method="POST" class="space-y-5" x-data="{ showPassword: false, showConfirm: false }">
        @csrf

        <!-- Nama Lengkap -->
        <div class="space-y-1.5">
            <label class="text-xs font-semibold text-gray-300 uppercase tracking-wider ml-1">Nama Lengkap</label>
            <div class="relative group/input">
                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                    <i class="fas fa-user text-gray-500 group-focus-within/input:text-amber-400 transition-colors"></i>
                </div>
                <input type="text" name="name" 
                       class="w-full pl-11 pr-4 py-3 bg-black/30 border border-white/10 rounded-xl focus:bg-black/50 focus:border-amber-500/50 focus:ring-2 focus:ring-amber-500/20 transition-all duration-300 outline-none text-white placeholder-gray-600 font-medium" 
                       placeholder="Nama Lengkap Anda" value="{{ old('name') }}" required autofocus>
            </div>
        </div>

        <!-- Two Column: Email & Phone -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <!-- Email -->
            <div class="space-y-1.5">
                <label class="text-xs font-semibold text-gray-300 uppercase tracking-wider ml-1">Email</label>
                <div class="relative group/input">
                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                        <i class="fas fa-envelope text-gray-500 group-focus-within/input:text-amber-400 transition-colors"></i>
                    </div>
                    <input type="email" name="email" 
                           class="w-full pl-11 pr-4 py-3 bg-black/30 border border-white/10 rounded-xl focus:bg-black/50 focus:border-amber-500/50 focus:ring-2 focus:ring-amber-500/20 transition-all duration-300 outline-none text-white placeholder-gray-600 font-medium" 
                           placeholder="email@contoh.com" value="{{ old('email') }}" required>
                </div>
            </div>

            <!-- No HP -->
            <div class="space-y-1.5">
                <label class="text-xs font-semibold text-gray-300 uppercase tracking-wider ml-1">No. WhatsApp</label>
                <div class="relative group/input">
                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                        <i class="fas fa-phone text-gray-500 group-focus-within/input:text-amber-400 transition-colors"></i>
                    </div>
                    <input type="text" name="no_hp" 
                           class="w-full pl-11 pr-4 py-3 bg-black/30 border border-white/10 rounded-xl focus:bg-black/50 focus:border-amber-500/50 focus:ring-2 focus:ring-amber-500/20 transition-all duration-300 outline-none text-white placeholder-gray-600 font-medium" 
                           placeholder="0812..." value="{{ old('no_hp') }}" required>
                </div>
            </div>
        </div>

        <!-- Password -->
        <div class="space-y-1.5">
            <label class="text-xs font-semibold text-gray-300 uppercase tracking-wider ml-1">Password</label>
            <div class="relative group/input">
                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                    <i class="fas fa-lock text-gray-500 group-focus-within/input:text-amber-400 transition-colors"></i>
                </div>
                <input :type="showPassword ? 'text' : 'password'" name="password" 
                       class="w-full pl-11 pr-12 py-3 bg-black/30 border border-white/10 rounded-xl focus:bg-black/50 focus:border-amber-500/50 focus:ring-2 focus:ring-amber-500/20 transition-all duration-300 outline-none text-white placeholder-gray-600 font-medium" 
                       placeholder="Minimal 8 karakter" required>
                <button type="button" @click="showPassword = !showPassword" class="absolute inset-y-0 right-0 pr-4 flex items-center text-gray-500 hover:text-gray-300 focus:outline-none transition-colors">
                    <i class="fas" :class="showPassword ? 'fa-eye-slash' : 'fa-eye'"></i>
                </button>
            </div>
        </div>

        <!-- Confirm Password -->
        <div class="space-y-1.5">
            <label class="text-xs font-semibold text-gray-300 uppercase tracking-wider ml-1">Konfirmasi Password</label>
            <div class="relative group/input">
                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                    <i class="fas fa-lock text-gray-500 group-focus-within/input:text-amber-400 transition-colors"></i>
                </div>
                <input :type="showConfirm ? 'text' : 'password'" name="password_confirmation" 
                       class="w-full pl-11 pr-12 py-3 bg-black/30 border border-white/10 rounded-xl focus:bg-black/50 focus:border-amber-500/50 focus:ring-2 focus:ring-amber-500/20 transition-all duration-300 outline-none text-white placeholder-gray-600 font-medium" 
                       placeholder="Ulangi password" required>
                <button type="button" @click="showConfirm = !showConfirm" class="absolute inset-y-0 right-0 pr-4 flex items-center text-gray-500 hover:text-gray-300 focus:outline-none transition-colors">
                    <i class="fas" :class="showConfirm ? 'fa-eye-slash' : 'fa-eye'"></i>
                </button>
            </div>
        </div>

        <!-- Submit Button -->
        <button type="submit" class="w-full py-4 bg-gradient-to-r from-amber-500 to-orange-600 hover:from-amber-400 hover:to-orange-500 text-white font-bold rounded-xl shadow-lg shadow-amber-500/20 transform hover:-translate-y-0.5 transition-all duration-300 flex items-center justify-center gap-2 group/btn mt-2">
            <span>Daftar Sekarang</span>
            <i class="fas fa-user-plus transform group-hover/btn:translate-x-1 transition-transform"></i>
        </button>

    </form>



    <!-- Login Link -->
    <div class="text-center mt-8">
        <a href="{{ route('login') }}" class="text-amber-500 hover:text-amber-400 font-bold transition-colors">Masuk disini</a>
    </div>

</div>
@endsection
