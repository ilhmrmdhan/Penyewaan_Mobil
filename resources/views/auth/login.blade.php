@extends('layouts.modern-auth')

@section('title', 'Login - Surya Rental Mobil')

@section('content')
<div class="bg-white/10 backdrop-blur-xl border border-white/20 rounded-3xl p-8 shadow-2xl relative overflow-hidden group">
    <!-- Back Arrow -->
    <a href="{{ route('landing') }}" class="absolute top-6 left-6 w-10 h-10 rounded-full bg-white/10 border border-white/10 flex items-center justify-center text-white hover:text-white hover:bg-white/20 hover:border-amber-500/50 transition-all duration-300 group shadow-lg">
        <i class="fas fa-arrow-left group-hover:-translate-x-0.5 transition-transform"></i>
    </a>

    
    <!-- Logo & Header -->
    <div class="text-center mb-10">
        <div class="inline-flex items-center justify-center w-16 h-16 rounded-2xl bg-gradient-to-tr from-amber-500 to-orange-600 shadow-lg shadow-amber-500/30 mb-4 transform group-hover:scale-110 transition-transform duration-500">
            <i class="fas fa-car text-white text-3xl"></i>
        </div>
        <h2 class="text-3xl font-bold text-white tracking-tight">Selamat Datang</h2>
        <p class="text-gray-400 text-sm mt-2">Masuk untuk melanjutkan perjalanan Anda.</p>
    </div>

    <!-- Error Alert -->
    @if($errors->any())
        <div class="bg-red-500/10 border border-red-500/20 rounded-xl p-4 mb-6 flex items-center gap-3 animate-pulse">
            <i class="fas fa-exclamation-circle text-red-400"></i>
            <span class="text-red-200 text-sm font-medium">{{ $errors->first() }}</span>
        </div>
    @endif

    <form action="{{ route('unified.login') }}" method="POST" class="space-y-6" x-data="{ showPassword: false }">
        @csrf

        <!-- Email Field -->
        <div class="space-y-2">
            <label class="text-xs font-semibold text-gray-300 uppercase tracking-wider ml-1">Email</label>
            <div class="relative group/input">
                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                    <i class="fas fa-envelope text-gray-500 group-focus-within/input:text-amber-400 transition-colors"></i>
                </div>
                <input type="email" name="email" 
                       class="w-full pl-11 pr-4 py-3.5 bg-black/30 border border-white/10 rounded-xl focus:bg-black/50 focus:border-amber-500/50 focus:ring-2 focus:ring-amber-500/20 transition-all duration-300 outline-none text-white placeholder-gray-600 font-medium" 
                       placeholder="nama@email.com" value="{{ old('email') }}" required autofocus>
            </div>
        </div>

        <!-- Password Field -->
        <div class="space-y-2">
            <div class="flex justify-between items-center ml-1">
                <label class="text-xs font-semibold text-gray-300 uppercase tracking-wider">Password</label>
                <a href="#" class="text-xs text-amber-500 hover:text-amber-400 transition-colors font-medium">Lupa Password?</a>
            </div>
            <div class="relative group/input">
                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                    <i class="fas fa-lock text-gray-500 group-focus-within/input:text-amber-400 transition-colors"></i>
                </div>
                <input :type="showPassword ? 'text' : 'password'" name="password" 
                       class="w-full pl-11 pr-12 py-3.5 bg-black/30 border border-white/10 rounded-xl focus:bg-black/50 focus:border-amber-500/50 focus:ring-2 focus:ring-amber-500/20 transition-all duration-300 outline-none text-white placeholder-gray-600 font-medium" 
                       placeholder="••••••••" required>
                <button type="button" @click="showPassword = !showPassword" class="absolute inset-y-0 right-0 pr-4 flex items-center text-gray-500 hover:text-gray-300 focus:outline-none transition-colors">
                    <i class="fas" :class="showPassword ? 'fa-eye-slash' : 'fa-eye'"></i>
                </button>
            </div>
        </div>

        <!-- Remember Me -->
        <div class="flex items-center ml-1">
            <label class="flex items-center cursor-pointer">
                <div class="relative">
                    <input type="checkbox" name="remember" class="sr-only peer">
                    <div class="w-5 h-5 border-2 border-gray-600 rounded bg-transparent peer-checked:bg-amber-500 peer-checked:border-amber-500 peer-checked:text-white transition-all"></div>
                </div>
                <span class="ml-2 text-sm text-gray-400 select-none">Ingat saya</span>
            </label>
        </div>

        <!-- Submit Button -->
        <button type="submit" class="w-full py-4 bg-gradient-to-r from-amber-500 to-orange-600 hover:from-amber-400 hover:to-orange-500 text-white font-bold rounded-xl shadow-lg shadow-amber-500/20 transform hover:-translate-y-0.5 transition-all duration-300 flex items-center justify-center gap-2 group/btn">
            <span>Masuk Sekarang</span>
            <i class="fas fa-arrow-right transform group-hover/btn:translate-x-1 transition-transform"></i>
        </button>

    </form>



    <!-- Register Link -->
    <div class="text-center mt-8">
        <p class="text-gray-400 text-sm">
            Belum punya akun? 
            <a href="{{ route('customer.register') }}" class="text-amber-500 hover:text-amber-400 font-bold transition-colors">Daftar Sekarang</a>
        </p>
    </div>

</div>
@endsection
