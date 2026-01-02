@extends('layouts.modern-dashboard')

@section('title', 'Pelanggan - Surya Rental Mobil')

@section('content')
<div class="space-y-6">
    <!-- Page Header -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-white">Data Pelanggan</h1>
            <p class="text-gray-400 text-sm">Kelola data pelanggan yang terdaftar.</p>
        </div>
        <div class="mt-4 md:mt-0">
            <a href="{{ route('customer.create') }}" class="btn-primary inline-flex items-center gap-2">
                <i class="fas fa-plus"></i> Tambah Pelanggan
            </a>
        </div>
    </div>

    <!-- Table Card -->
    <div class="card overflow-hidden p-0">
        <div class="p-6 border-b border-white/10 flex justify-between items-center">
            <div class="w-full flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <h3 class="text-lg font-bold text-white flex items-center gap-2">
                    <i class="fas fa-users text-amber-400"></i> Daftar Pelanggan
                </h3>
                <form action="{{ route('customer.index') }}" method="GET" class="w-full md:w-auto flex gap-3">
                    <select name="sort" onchange="this.form.submit()" 
                        class="pl-4 pr-8 py-2 rounded-xl border border-white/10 bg-white/5 text-white focus:outline-none focus:border-amber-500 focus:ring-1 focus:ring-amber-500 transition-colors text-sm">
                        <option value="a_z" {{ request('sort') == 'a_z' ? 'selected' : '' }} class="bg-gray-900">Nama (A-Z)</option>
                        <option value="z_a" {{ request('sort') == 'z_a' ? 'selected' : '' }} class="bg-gray-900">Nama (Z-A)</option>
                    </select>
                    
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-search text-gray-400"></i>
                        </div>
                        <input type="text" name="search" value="{{ request('search') }}" 
                            class="w-full md:w-64 pl-10 pr-4 py-2 rounded-xl border border-white/10 bg-white/5 text-white placeholder-gray-400 focus:outline-none focus:border-amber-500 focus:ring-1 focus:ring-amber-500 transition-colors text-sm"
                            placeholder="Cari pelanggan...">
                    </div>
                </form>
            </div>
        </div>
        
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="table-header border-b border-white/10">
                        <th class="py-4 px-6 font-semibold text-gray-400">ID</th>
                        <th class="py-4 px-6 font-semibold text-gray-400">Nama</th>
                        <th class="py-4 px-6 font-semibold text-gray-400">Email</th>
                        <th class="py-4 px-6 font-semibold text-gray-400">No HP</th>
                        <th class="py-4 px-6 font-semibold text-right text-gray-400">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/5">
                    @forelse($customers as $customer)
                    <tr class="table-row">
                        <td class="py-4 px-6 text-gray-500">#{{ $customer->id }}</td>
                        <td class="py-4 px-6 font-medium text-white">{{ $customer->name }}</td>
                        <td class="py-4 px-6 text-gray-400">{{ $customer->email }}</td>
                        <td class="py-4 px-6 text-gray-400">{{ $customer->no_hp }}</td>
                        <td class="py-4 px-6 text-right space-x-2">
                            <a href="{{ route('customer.edit', $customer->id) }}" class="inline-flex items-center px-3 py-1.5 bg-amber-500/10 text-amber-400 rounded-lg hover:bg-amber-500/20 transition-colors text-xs font-medium border border-amber-500/20" title="Ubah">
                                <i class="fas fa-edit"></i>
                            </a>
                            {{-- Delete functionality disabled to preserve data integrity --}}
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="py-12 text-center text-gray-500">
                            <i class="fas fa-inbox text-4xl mb-3 text-gray-600"></i>
                            <p>Belum ada data pelanggan.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
