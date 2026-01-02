<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Surya Rental Mobil')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
</head>
<body class="font-sans antialiased text-gray-200 bg-gray-900 flex flex-col min-h-screen relative">

    <!-- Fixed Background -->
    <div class="fixed inset-0 z-0 bg-gray-900">
        <div class="absolute inset-0 bg-gradient-to-br from-gray-900 via-gray-900 to-black"></div>
        <div class="absolute inset-0 bg-[url('https://www.transparenttextures.com/patterns/carbon-fibre.png')] opacity-20"></div>
    </div>

    <!-- Navbar -->
    <nav x-data="{ open: false, scrolled: false }" 
         @scroll.window="scrolled = (window.pageYOffset > 20)"
         :class="{ 'bg-black/60 backdrop-blur-xl border-b border-white/10': scrolled, 'bg-transparent': !scrolled }"
         class="fixed w-full z-50 transition-all duration-300 top-0">
        <div class="container mx-auto px-6 py-4">
            <div class="flex justify-between items-center"> 
                <a href="{{ route('landing') }}" class="text-2xl font-bold flex items-center gap-2 group">
                    <i class="fas fa-car-side text-amber-500 text-3xl group-hover:scale-110 transition-transform duration-200"></i>
                    <span class="bg-clip-text text-transparent bg-gradient-to-r from-amber-500 to-orange-500">Surya Rental</span>
                </a>

                <!-- Desktop Menu -->
                <div class="hidden md:flex space-x-8 items-center">
                    <a href="{{ route('landing') }}" class="text-gray-300 hover:text-amber-400 font-medium transition-colors text-sm uppercase tracking-wide">Beranda</a>
                    <a href="#layanan" class="text-gray-300 hover:text-amber-400 font-medium transition-colors text-sm uppercase tracking-wide">Layanan</a>
                    <a href="#katalog" class="text-gray-300 hover:text-amber-400 font-medium transition-colors text-sm uppercase tracking-wide">Armada</a>
                    <a href="#contact" class="text-gray-300 hover:text-amber-400 font-medium transition-colors text-sm uppercase tracking-wide">Kontak</a>
                @if(Auth::guard('admin')->check())
                    <a href="{{ route('admin.dashboard') }}" class="btn-primary text-sm">Dashboard</a>
                @elseif(Auth::guard('web')->check())
                    <a href="{{ route('customer.dashboard') }}" class="btn-primary text-sm">Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="px-5 py-2 text-amber-400 font-semibold border border-amber-500/50 rounded-full hover:bg-amber-500/10 hover:border-amber-400 transition-all shadow-lg shadow-amber-500/10 text-sm">Login</a>
                @endif
            </div>

            <!-- Mobile Menu Button -->
            <button @click="open = !open" class="md:hidden text-white focus:outline-none">
                <i class="fas fa-bars text-2xl"></i>
            </button>
        </div>
    </div>

    <!-- Mobile Menu -->
    <div x-show="open" 
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0 -translate-y-4"
         x-transition:enter-end="opacity-100 translate-y-0"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100 translate-y-0"
         x-transition:leave-end="opacity-0 -translate-y-4"
         class="md:hidden bg-black/90 backdrop-blur-xl border-t border-white/10">
        <div class="px-4 py-6 space-y-4 flex flex-col items-center">
            <a href="{{ route('landing') }}" class="text-gray-300 hover:text-amber-400 font-medium">Beranda</a>
            <a href="#layanan" class="text-gray-300 hover:text-amber-400 font-medium">Layanan</a>
            <a href="#katalog" class="text-gray-300 hover:text-amber-400 font-medium">Armada</a>
            <a href="#contact" class="text-gray-300 hover:text-amber-400 font-medium">Kontak</a>
            @if(Auth::guard('admin')->check())
                <a href="{{ route('admin.dashboard') }}" class="btn-primary w-full text-center">Dashboard</a>
            @elseif(Auth::guard('web')->check())
                <a href="{{ route('customer.dashboard') }}" class="btn-primary w-full text-center">Dashboard</a>
            @else
                <a href="{{ route('login') }}" class="text-amber-400 font-semibold border border-amber-500/50 px-6 py-2 rounded-full w-full text-center">Login</a>
            @endif
        </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="flex-grow pt-20 relative z-10">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-black/40 backdrop-blur-lg border-t border-white/10 text-white mt-auto relative z-10">
        <div class="container mx-auto px-6 py-12">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 text-center md:text-left">
                <div>
                    <h3 class="text-xl font-bold mb-4 flex items-center justify-center md:justify-start gap-2">
                        <i class="fas fa-car text-amber-500"></i> Surya Rental
                    </h3>
                    <p class="text-gray-400 text-sm leading-relaxed">Solusi transportasi terbaik untuk perjalanan nyaman dan aman. Kami menyediakan armada berkualitas dengan harga kompetitif.</p>
                </div>
                <div>
                    <h3 class="text-lg font-semibold mb-4 text-amber-500">Link Cepat</h3>
                    <ul class="space-y-2 text-sm">
                        <li><a href="#layanan" class="text-gray-400 hover:text-amber-400 transition-colors">Layanan</a></li>
                        <li><a href="#contact" class="text-gray-400 hover:text-amber-400 transition-colors">Kontak</a></li>
                        <li><a href="{{ route('login') }}" class="text-gray-400 hover:text-amber-400 transition-colors">Login Admin</a></li>
                    </ul>
                </div>
                <div>
                    <h3 class="text-lg font-semibold mb-4 text-amber-500">Kontak</h3>
                    <p class="text-gray-400 mb-2 text-sm"><i class="fas fa-envelope mr-2"></i> suryarentalmobil@gmail.com</p>
                    <p class="text-gray-400 text-sm"><i class="fas fa-phone mr-2"></i> 0812-3456-7890</p>
                </div>
            </div>
            <div class="border-t border-white/5 mt-12 pt-8 text-center text-gray-500 text-xs">
                &copy; {{ date('Y') }} Surya Rental Mobil. All rights reserved.
            </div>
        </div>
    </footer>

</body>
</html>
