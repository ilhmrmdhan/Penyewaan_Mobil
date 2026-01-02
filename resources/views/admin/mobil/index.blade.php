@extends('layouts.modern-dashboard')

@section('title', 'Mobil - Surya Rental Mobil')

@section('content')
<div class="space-y-6" x-data="{ updating: false }">
    <!-- Page Header -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-white">Data Mobil</h1>
            <p class="text-gray-400 text-sm">Kelola armada mobil rental.</p>
        </div>
        <div class="mt-4 md:mt-0">
            <a href="{{ route('mobil.create') }}" class="btn-primary inline-flex items-center gap-2">
                <i class="fas fa-plus"></i> Tambah Mobil
            </a>
        </div>
    </div>

    <!-- Table Card -->
    <div class="card overflow-hidden p-0">
        <div class="p-6 border-b border-white/10 flex justify-between items-center">
            <div class="w-full flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <h3 class="text-lg font-bold text-white flex items-center gap-2">
                    <i class="fas fa-car text-amber-400"></i> Daftar Mobil
                </h3>
                <form action="{{ route('mobil.index') }}" method="GET" class="w-full md:w-auto flex gap-3">
                    <select name="bahan_bakar" onchange="this.form.submit()" 
                        class="pl-4 pr-8 py-2 rounded-xl border border-white/10 bg-white/5 text-white focus:outline-none focus:border-amber-500 focus:ring-1 focus:ring-amber-500 transition-colors text-sm">
                        <option value="" class="bg-gray-900">Semua BB</option>
                        <option value="Bensin" {{ request('bahan_bakar') == 'Bensin' ? 'selected' : '' }} class="bg-gray-900">Bensin</option>
                        <option value="Diesel" {{ request('bahan_bakar') == 'Diesel' ? 'selected' : '' }} class="bg-gray-900">Diesel</option>
                        <option value="Listrik" {{ request('bahan_bakar') == 'Listrik' ? 'selected' : '' }} class="bg-gray-900">Listrik</option>
                    </select>

                    <select name="transmisi" onchange="this.form.submit()" 
                        class="pl-4 pr-8 py-2 rounded-xl border border-white/10 bg-white/5 text-white focus:outline-none focus:border-amber-500 focus:ring-1 focus:ring-amber-500 transition-colors text-sm">
                        <option value="" class="bg-gray-900">Semua Transmisi</option>
                        <option value="Manual" {{ request('transmisi') == 'Manual' ? 'selected' : '' }} class="bg-gray-900">Manual</option>
                        <option value="Automatic" {{ request('transmisi') == 'Automatic' ? 'selected' : '' }} class="bg-gray-900">Automatic</option>
                    </select>

                    <select name="status" onchange="this.form.submit()" 
                        class="pl-4 pr-8 py-2 rounded-xl border border-white/10 bg-white/5 text-white focus:outline-none focus:border-amber-500 focus:ring-1 focus:ring-amber-500 transition-colors text-sm">
                        <option value="" class="bg-gray-900">Semua Status</option>
                        <option value="tersedia" {{ request('status') == 'tersedia' ? 'selected' : '' }} class="bg-gray-900">Tersedia</option>
                        <option value="disewa" {{ request('status') == 'disewa' ? 'selected' : '' }} class="bg-gray-900">Disewa</option>
                        <option value="maintenance" {{ request('status') == 'maintenance' ? 'selected' : '' }} class="bg-gray-900">Maintenance</option>
                    </select>

                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-search text-gray-400"></i>
                        </div>
                        <input type="text" name="search" value="{{ request('search') }}" 
                            class="w-full md:w-64 pl-10 pr-4 py-2 rounded-xl border border-white/10 bg-white/5 text-white placeholder-gray-400 focus:outline-none focus:border-amber-500 focus:ring-1 focus:ring-amber-500 transition-colors text-sm"
                            placeholder="Cari mobil...">
                    </div>
                </form>
            </div>
        </div>
        
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="table-header border-b border-white/10">
                        <th class="py-4 px-6 font-semibold text-gray-400">No Polisi</th>
                        <th class="py-4 px-6 font-semibold text-gray-400">Gambar</th>
                        <th class="py-4 px-6 font-semibold text-gray-400">Merk Mobil</th>
                        <th class="py-4 px-6 font-semibold text-gray-400">Bahan Bakar</th>
                        <th class="py-4 px-6 font-semibold text-gray-400">Transmisi</th>
                        <th class="py-4 px-6 font-semibold text-gray-400">Status</th>
                        <th class="py-4 px-6 font-semibold text-gray-400">Harga Sewa</th>
                        <th class="py-4 px-6 font-semibold text-right text-gray-400">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/5">
                    @forelse($mobils as $mobil)
                    <tr class="table-row">
                        <td class="py-4 px-6">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded text-xs font-medium bg-white/10 text-white border border-white/10">
                                {{ $mobil->no_polisi }}
                            </span>
                        </td>
                        <td class="py-4 px-6">
                            <div class="h-12 w-20 rounded-lg bg-black/20 overflow-hidden border border-white/10">
                                @if($mobil->gambar)
                                    <img src="{{ asset($mobil->gambar) }}" alt="Mobil" class="w-full h-full object-cover">
                                @else
                                    <div class="flex items-center justify-center h-full text-gray-400">
                                        <i class="fas fa-image"></i>
                                    </div>
                                @endif
                            </div>
                        </td>
                        <td class="py-4 px-6 font-medium text-white">{{ $mobil->merk_mobil }}</td>
                        <td class="py-4 px-6">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded text-xs font-medium bg-blue-500/10 text-blue-400 border border-blue-500/20">
                                {{ $mobil->bahan_bakar ?? '-' }}
                            </span>
                        </td>
                        <td class="py-4 px-6">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded text-xs font-medium bg-purple-500/10 text-purple-400 border border-purple-500/20">
                                {{ $mobil->transmisi ?? '-' }}
                            </span>
                        </td>
                        <td class="py-4 px-6">
                            <select 
                                onchange="updateStatus('{{ $mobil->no_polisi }}', this.value)"
                                class="px-3 py-1.5 rounded-lg text-xs font-medium border transition-colors cursor-pointer
                                    {{ $mobil->status == 'tersedia' ? 'bg-green-500/10 text-green-400 border-green-500/20 hover:bg-green-500/20' : '' }}
                                    {{ $mobil->status == 'disewa' ? 'bg-blue-500/10 text-blue-400 border-blue-500/20 hover:bg-blue-500/20' : '' }}
                                    {{ $mobil->status == 'maintenance' ? 'bg-red-500/10 text-red-400 border-red-500/20 hover:bg-red-500/20' : '' }}">
                                <option value="tersedia" {{ $mobil->status == 'tersedia' ? 'selected' : '' }} class="bg-gray-900">✓ Tersedia</option>
                                <option value="disewa" {{ $mobil->status == 'disewa' ? 'selected' : '' }} class="bg-gray-900">🚗 Disewa</option>
                                <option value="maintenance" {{ $mobil->status == 'maintenance' ? 'selected' : '' }} class="bg-gray-900">🔧 Maintenance</option>
                            </select>
                        </td>
                        <td class="py-4 px-6 text-amber-400 font-bold">Rp {{ number_format($mobil->harga_sewa, 0, ',', '.') }}</td>
                        <td class="py-4 px-6 text-right space-x-2">
                            <a href="{{ route('mobil.edit', $mobil->no_polisi) }}" class="inline-flex items-center px-3 py-1.5 bg-amber-500/10 text-amber-400 rounded-lg hover:bg-amber-500/20 transition-colors text-xs font-medium border border-amber-500/20" title="Ubah">
                                <i class="fas fa-edit"></i>
                            </a>
                            {{-- Delete functionality disabled to preserve data integrity --}}
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="py-12 text-center text-gray-400">
                            <i class="fas fa-car text-4xl mb-3 text-gray-600"></i>
                            <p>Belum ada data mobil.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
function updateStatus(no_polisi, newStatus) {
    if (!confirm('Ubah status mobil ini?')) {
        location.reload(); // Reset dropdown if cancelled
        return;
    }

    fetch(`/admin/mobil/${no_polisi}/update-status`, {
        method: 'PATCH',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({ status: newStatus })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Show success message
            alert('Status berhasil diubah!');
            location.reload(); // Reload to update colors
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Gagal mengubah status');
        location.reload();
    });
}
</script>
@endsection
