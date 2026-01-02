<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard - Surya Rental')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
</head>
<body class="font-sans antialiased text-gray-200 bg-gray-900" x-data="{ sidebarOpen: false, sidebarExpanded: true }">
    
    <!-- Fixed Background -->
    <div class="fixed inset-0 z-0 bg-gray-900">
        <div class="absolute inset-0 bg-gradient-to-br from-gray-900 via-gray-900 to-black"></div>
        <div class="absolute inset-0 bg-[url('https://www.transparenttextures.com/patterns/carbon-fibre.png')] opacity-10"></div>
    </div>

    <div class="relative z-10 flex h-screen overflow-hidden">
        <!-- Sidebar Backdrop -->
        <div x-show="sidebarOpen" @click="sidebarOpen = false" x-transition:enter="transition-opacity ease-linear duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="transition-opacity ease-linear duration-300" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" class="fixed inset-0 bg-black/80 z-40 lg:hidden"></div>

        <!-- Sidebar -->
        <aside :class="(sidebarOpen ? 'translate-x-0' : '-translate-x-full') + ' ' + (sidebarExpanded ? 'lg:w-64' : 'lg:w-20')" class="fixed z-50 lg:static lg:translate-x-0 w-64 h-full bg-black/40 backdrop-blur-xl border-r border-white/10 shadow-2xl transition-all duration-300 ease-in-out flex flex-col">
            <!-- Logo -->
            <div class="h-20 flex items-center px-4 border-b border-white/10 justify-between">
                <a href="#" class="flex items-center gap-3 group overflow-hidden whitespace-nowrap">
                    <div class="w-10 h-10 rounded-xl bg-gradient-to-tr from-amber-500 to-orange-600 flex items-center justify-center shadow-lg shadow-amber-500/20 group-hover:scale-110 transition-transform shrink-0">
                        <i class="fas fa-car text-white text-lg"></i>
                    </div>
                    <span class="font-bold text-xl text-white tracking-wide transition-opacity duration-300" x-show="sidebarExpanded">Surya Rental</span>
                </a>
                <!-- Desktop Toggle -->
                <button @click="sidebarExpanded = !sidebarExpanded" class="hidden lg:flex w-6 h-6 items-center justify-center rounded-full bg-white/5 hover:bg-white/10 text-gray-400 hover:text-white transition-colors">
                    <i class="fas" :class="sidebarExpanded ? 'fa-chevron-left' : 'fa-chevron-right'"></i>
                </button>
            </div>

            <!-- Menu Content -->
            <div class="flex-1 overflow-y-auto py-6 px-3 space-y-1 overflow-x-hidden">
                
                @if(Auth::guard('admin')->check())
                    <!-- ADMIN MENU -->
                    <p class="px-3 text-xs font-bold text-gray-500 uppercase tracking-widest mb-3 whitespace-nowrap" x-show="sidebarExpanded" x-transition>Administrator</p>
                    <div x-show="!sidebarExpanded" class="h-4 border-b border-white/5 mb-3 mx-2" title="Administrator"></div>
                    
                    <a href="{{ route('admin.dashboard') }}" class="flex items-center px-3 py-2.5 text-sm font-medium rounded-xl transition-all duration-200 group {{ request()->routeIs('admin.dashboard') ? 'bg-amber-500/20 text-amber-400 border border-amber-500/20' : 'text-gray-400 hover:text-white hover:bg-white/5' }}" :title="!sidebarExpanded ? 'Dashboard' : ''">
                        <div class="w-5 flex justify-center shrink-0">
                            <i class="fas fa-tachometer-alt {{ request()->routeIs('admin.dashboard') ? 'text-amber-400' : 'text-gray-500 group-hover:text-white' }}"></i>
                        </div>
                        <span class="ml-3 whitespace-nowrap transition-opacity duration-300" x-show="sidebarExpanded">Dashboard</span>
                    </a>
                    
                    <a href="{{ route('customer.index') }}" class="flex items-center px-3 py-2.5 text-sm font-medium rounded-xl transition-all duration-200 group {{ request()->routeIs('customer.*') ? 'bg-amber-500/20 text-amber-400 border border-amber-500/20' : 'text-gray-400 hover:text-white hover:bg-white/5' }}" :title="!sidebarExpanded ? 'Pelanggan' : ''">
                        <div class="w-5 flex justify-center shrink-0">
                            <i class="fas fa-users {{ request()->routeIs('customer.*') ? 'text-amber-400' : 'text-gray-500 group-hover:text-white' }}"></i>
                        </div>
                        <span class="ml-3 whitespace-nowrap transition-opacity duration-300" x-show="sidebarExpanded">Pelanggan</span>
                    </a>
                    
                    <a href="{{ route('mobil.index') }}" class="flex items-center px-3 py-2.5 text-sm font-medium rounded-xl transition-all duration-200 group {{ request()->routeIs('mobil.*') ? 'bg-amber-500/20 text-amber-400 border border-amber-500/20' : 'text-gray-400 hover:text-white hover:bg-white/5' }}" :title="!sidebarExpanded ? 'Mobil' : ''">
                        <div class="w-5 flex justify-center shrink-0">
                            <i class="fas fa-car {{ request()->routeIs('mobil.*') ? 'text-amber-400' : 'text-gray-500 group-hover:text-white' }}"></i>
                        </div>
                        <span class="ml-3 whitespace-nowrap transition-opacity duration-300" x-show="sidebarExpanded">Mobil</span>
                    </a>
                    
                    <a href="{{ route('sewa.create') }}" class="flex items-center px-3 py-2.5 text-sm font-medium rounded-xl transition-all duration-200 group {{ request()->routeIs('sewa.create') ? 'bg-amber-500/20 text-amber-400 border border-amber-500/20' : 'text-gray-400 hover:text-white hover:bg-white/5' }}" :title="!sidebarExpanded ? 'Buat Pesanan' : ''">
                        <div class="w-5 flex justify-center shrink-0">
                            <i class="fas fa-plus-circle {{ request()->routeIs('sewa.create') ? 'text-amber-400' : 'text-gray-500 group-hover:text-white' }}"></i>
                        </div>
                        <span class="ml-3 whitespace-nowrap transition-opacity duration-300" x-show="sidebarExpanded">Buat Pesanan</span>
                    </a>
                    
                    <a href="{{ route('sewa.index') }}" class="flex items-center px-3 py-2.5 text-sm font-medium rounded-xl transition-all duration-200 group {{ request()->routeIs('sewa.index') || (request()->routeIs('sewa.detail') && request()->query('from') != 'riwayat') ? 'bg-amber-500/20 text-amber-400 border border-amber-500/20' : 'text-gray-400 hover:text-white hover:bg-white/5' }}" :title="!sidebarExpanded ? 'Sewa Aktif' : ''">
                        <div class="w-5 flex justify-center shrink-0">
                            <i class="fas fa-file-invoice {{ request()->routeIs('sewa.index') || (request()->routeIs('sewa.detail') && request()->query('from') != 'riwayat') ? 'text-amber-400' : 'text-gray-500 group-hover:text-white' }}"></i>
                        </div>
                        <span class="ml-3 whitespace-nowrap transition-opacity duration-300" x-show="sidebarExpanded">Sewa Aktif</span>
                    </a>

                    <a href="{{ route('sewa.riwayat') }}" class="flex items-center px-3 py-2.5 text-sm font-medium rounded-xl transition-all duration-200 group {{ request()->routeIs('sewa.riwayat') || (request()->routeIs('sewa.detail') && request()->query('from') == 'riwayat') ? 'bg-amber-500/20 text-amber-400 border border-amber-500/20' : 'text-gray-400 hover:text-white hover:bg-white/5' }}" :title="!sidebarExpanded ? 'Riwayat Pesanan' : ''">
                        <div class="w-5 flex justify-center shrink-0">
                            <i class="fas fa-history {{ request()->routeIs('sewa.riwayat') || (request()->routeIs('sewa.detail') && request()->query('from') == 'riwayat') ? 'text-amber-400' : 'text-gray-500 group-hover:text-white' }}"></i>
                        </div>
                        <span class="ml-3 whitespace-nowrap transition-opacity duration-300" x-show="sidebarExpanded">Riwayat Pesanan</span>
                    </a>

                @else
                    <!-- CUSTOMER MENU -->
                    <p class="px-3 text-xs font-bold text-gray-500 uppercase tracking-widest mb-3 whitespace-nowrap" x-show="sidebarExpanded" x-transition>Customer Area</p>
                    <div x-show="!sidebarExpanded" class="h-4 border-b border-white/5 mb-3 mx-2" title="Customer Area"></div>
                    
                    <a href="{{ route('customer.dashboard') }}" class="flex items-center px-3 py-2.5 text-sm font-medium rounded-xl transition-all duration-200 group {{ request()->routeIs('customer.dashboard') ? 'bg-amber-500/20 text-amber-400 border border-amber-500/20' : 'text-gray-400 hover:text-white hover:bg-white/5' }}" :title="!sidebarExpanded ? 'Dashboard' : ''">
                        <div class="w-5 flex justify-center shrink-0">
                            <i class="fas fa-tachometer-alt"></i>
                        </div>
                        <span class="ml-3 whitespace-nowrap transition-opacity duration-300" x-show="sidebarExpanded">Dashboard</span>
                    </a>
                    
                    <a href="{{ route('customer.katalog') }}" class="flex items-center px-3 py-2.5 text-sm font-medium rounded-xl transition-all duration-200 group {{ request()->routeIs('customer.katalog') ? 'bg-amber-500/20 text-amber-400 border border-amber-500/20' : 'text-gray-400 hover:text-white hover:bg-white/5' }}" :title="!sidebarExpanded ? 'Katalog Mobil' : ''">
                        <div class="w-5 flex justify-center shrink-0">
                            <i class="fas fa-car"></i>
                        </div>
                        <span class="ml-3 whitespace-nowrap transition-opacity duration-300" x-show="sidebarExpanded">Katalog Mobil</span>
                    </a>
                    
                    <a href="{{ route('customer.pesanan.create') }}" class="flex items-center px-3 py-2.5 text-sm font-medium rounded-xl transition-all duration-200 group {{ request()->routeIs('customer.pesanan.create') ? 'bg-amber-500/20 text-amber-400 border border-amber-500/20' : 'text-gray-400 hover:text-white hover:bg-white/5' }}" :title="!sidebarExpanded ? 'Buat Pesanan' : ''">
                        <div class="w-5 flex justify-center shrink-0">
                            <i class="fas fa-plus-circle"></i>
                        </div>
                        <span class="ml-3 whitespace-nowrap transition-opacity duration-300" x-show="sidebarExpanded">Buat Pesanan</span>
                    </a>
                    
                    <a href="{{ route('customer.pesanan') }}" class="flex items-center px-3 py-2.5 text-sm font-medium rounded-xl transition-all duration-200 group {{ request()->routeIs('customer.pesanan') || (request()->routeIs('customer.pesanan.show') && request()->query('from') != 'riwayat') && !request()->routeIs('customer.pesanan.create') ? 'bg-amber-500/20 text-amber-400 border border-amber-500/20' : 'text-gray-400 hover:text-white hover:bg-white/5' }}" :title="!sidebarExpanded ? 'Pesanan Saya' : ''">
                        <div class="w-5 flex justify-center shrink-0">
                            <i class="fas fa-shopping-cart {{ request()->routeIs('customer.pesanan') || (request()->routeIs('customer.pesanan.show') && request()->query('from') != 'riwayat') && !request()->routeIs('customer.pesanan.create') ? 'text-amber-400' : 'text-gray-500 group-hover:text-white' }}"></i>
                        </div>
                        <span class="ml-3 whitespace-nowrap transition-opacity duration-300" x-show="sidebarExpanded">Pesanan Saya</span>
                    </a>

                    <a href="{{ route('customer.riwayat') }}" class="flex items-center px-3 py-2.5 text-sm font-medium rounded-xl transition-all duration-200 group {{ request()->routeIs('customer.riwayat') || (request()->routeIs('customer.pesanan.show') && request()->query('from') == 'riwayat') ? 'bg-amber-500/20 text-amber-400 border border-amber-500/20' : 'text-gray-400 hover:text-white hover:bg-white/5' }}" :title="!sidebarExpanded ? 'Riwayat Pesanan' : ''">
                        <div class="w-5 flex justify-center shrink-0">
                            <i class="fas fa-history {{ request()->routeIs('customer.riwayat') || (request()->routeIs('customer.pesanan.show') && request()->query('from') == 'riwayat') ? 'text-amber-400' : 'text-gray-500 group-hover:text-white' }}"></i>
                        </div>
                        <span class="ml-3 whitespace-nowrap transition-opacity duration-300" x-show="sidebarExpanded">Riwayat Pesanan</span>
                    </a>
                @endif
                
            </div>

            <!-- Profile Bottom -->
            <div class="p-4 border-t border-white/10 bg-black/20">
                <div class="flex items-center gap-3" :class="!sidebarExpanded ? 'justify-center' : ''">
                    <div class="w-10 h-10 rounded-full bg-gradient-to-tr from-gray-700 to-gray-600 border border-white/10 flex items-center justify-center text-white font-bold text-sm shadow-inner shrink-0">
                        {{ substr(Auth::guard('admin')->check() ? Auth::guard('admin')->user()->nama : Auth::user()->name, 0, 1) }}
                    </div>
                    <div class="flex-1 min-w-0" x-show="sidebarExpanded">
                        <p class="text-sm font-bold text-white truncate">
                            {{ Auth::guard('admin')->check() ? Auth::guard('admin')->user()->nama : Auth::user()->name }}
                        </p>
                        <p class="text-xs text-gray-400 truncate">
                            {{ Auth::guard('admin')->check() ? 'Admin' : 'Customer' }}
                        </p>
                    </div>
                    <form action="{{ route('unified.logout') }}" method="POST" x-show="sidebarExpanded">
                        @csrf
                        <button type="submit" class="w-8 h-8 rounded-lg flex items-center justify-center text-red-500 hover:text-red-400 hover:bg-red-500/10 transition-all border border-transparent hover:border-red-500/20" title="Logout" onclick="return confirm('Yakin ingin keluar?')">
                            <i class="fas fa-sign-out-alt"></i>
                        </button>
                    </form>
                </div>
            </div>
        </aside>

        <!-- Main Content Wrapper -->
        <div class="flex-1 flex flex-col h-screen overflow-hidden relative">
            
            <!-- Topbar (Mobile Only) -->
            <header class="lg:hidden h-16 bg-black/40 backdrop-blur-md border-b border-white/10 flex items-center justify-between px-4 z-30">
                <a href="#" class="flex items-center gap-2 font-bold text-lg text-white">
                    <i class="fas fa-car-side text-amber-500"></i> Surya Rental
                </a>
                <button @click="sidebarOpen = true" class="text-white p-2 rounded-lg bg-white/10">
                    <i class="fas fa-bars"></i>
                </button>
            </header>

            <!-- Page Content -->
            <main class="flex-1 overflow-y-auto p-4 lg:p-8 scroll-smooth">
                <!-- Flash Messages -->
                @if(session('success'))
                    <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 3000)" class="mb-6 bg-green-500/10 text-green-400 px-4 py-3.5 rounded-xl border border-green-500/20 flex items-center gap-3 shadow-lg" role="alert">
                        <div class="w-6 h-6 rounded-full bg-green-500/20 flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-check text-xs"></i>
                        </div>
                        <span class="font-medium text-sm">{{ session('success') }}</span>
                    </div>
                @endif

                @if(session('error'))
                    <div class="mb-6 bg-red-500/10 text-red-400 px-4 py-3.5 rounded-xl border border-red-500/20 flex items-center gap-3 shadow-lg" role="alert">
                        <div class="w-6 h-6 rounded-full bg-red-500/20 flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-exclamation text-xs"></i>
                        </div>
                        <span class="font-medium text-sm">{{ session('error') }}</span>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>
