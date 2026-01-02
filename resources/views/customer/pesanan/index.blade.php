@extends('layouts.modern-dashboard')

@section('title', 'Pesanan Saya - Surya Rental Mobil')

@section('content')
<div class="space-y-6" x-data="{ 
    paymentModalOpen: false, 
    kwitansi: '', 
    total: '', 
    actionRoute: '',
    openPaymentModal(id, amount, route) {
        this.kwitansi = id;
        this.total = amount;
        this.actionRoute = route;
        this.paymentModalOpen = true;
    }
}">
    <!-- Page Header -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-white">Pesanan Saya</h1>
            <p class="text-gray-400 text-sm">Kelola pesanan aktif Anda.</p>
        </div>
        <div class="mt-4 md:mt-0">
            <a href="{{ route('customer.pesanan.create') }}" class="btn-primary inline-flex items-center gap-2">
                <i class="fas fa-plus"></i> Buat Pesanan Baru
            </a>
        </div>
    </div>

    <!-- Orders Table -->
    <div class="card overflow-hidden p-0">
        <div class="p-6 border-b border-white/10 bg-white/5">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <h3 class="text-lg font-bold text-white flex items-center gap-2">
                    <i class="fas fa-shopping-cart text-amber-500"></i> Daftar Pesanan
                </h3>
                <form action="{{ route('customer.pesanan') }}" method="GET" class="w-full md:w-auto flex flex-col md:flex-row gap-3">
                    <select name="sort" onchange="this.form.submit()" 
                        class="pl-4 pr-8 py-2 rounded-xl border border-white/10 bg-white/5 text-white focus:outline-none focus:border-amber-500 focus:ring-1 focus:ring-amber-500 transition-colors text-sm">
                        <option value="latest" {{ request('sort') == 'latest' ? 'selected' : '' }} class="bg-gray-900">Terbaru</option>
                        <option value="oldest" {{ request('sort') == 'oldest' ? 'selected' : '' }} class="bg-gray-900">Terlama</option>
                    </select>

                    <select name="status" onchange="this.form.submit()" 
                        class="pl-4 pr-8 py-2 rounded-xl border border-white/10 bg-white/5 text-white focus:outline-none focus:border-amber-500 focus:ring-1 focus:ring-amber-500 transition-colors text-sm">
                        <option value="" class="bg-gray-900">Semua Status</option>
                        <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }} class="bg-gray-900">Menunggu Bayar</option>
                        <option value="menunggu_verifikasi" {{ request('status') == 'menunggu_verifikasi' ? 'selected' : '' }} class="bg-gray-900">Menunggu Verifikasi</option>
                        <option value="dikonfirmasi" {{ request('status') == 'dikonfirmasi' ? 'selected' : '' }} class="bg-gray-900">Dikonfirmasi</option>
                    </select>
                    
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-search text-gray-400"></i>
                        </div>
                        <input type="text" name="search" value="{{ request('search') }}" 
                            class="w-full md:w-64 pl-10 pr-4 py-2 rounded-xl border border-white/10 bg-white/5 text-white placeholder-gray-400 focus:outline-none focus:border-amber-500 focus:ring-1 focus:ring-amber-500 transition-colors text-sm"
                            placeholder="Cari Kwitansi / Mobil...">
                    </div>
                </form>
            </div>
        </div>
        
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="table-header border-b border-white/10">
                        <th class="py-4 px-6 font-semibold text-gray-400">No Kwitansi</th>
                        <th class="py-4 px-6 font-semibold text-gray-400">Tanggal</th>
                        <th class="py-4 px-6 font-semibold text-gray-400">Mobil</th>
                        <th class="py-4 px-6 font-semibold text-gray-400">Total</th>
                        <th class="py-4 px-6 font-semibold text-gray-400">Status</th>
                        <th class="py-4 px-6 font-semibold text-center text-gray-400">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/5">
                    @forelse($pesanans as $pesanan)
                    <tr class="table-row">
                        <td class="py-4 px-6">
                            <span class="font-mono text-sm font-medium text-gray-300 bg-white/10 px-2 py-1 rounded border border-white/5">
                                {{ $pesanan->no_kwitansi }}
                            </span>
                        </td>
                        <td class="py-4 px-6 text-gray-400 text-sm">{{ $pesanan->tanggal_transaksi->format('d/m/Y') }}</td>
                        <td class="py-4 px-6">
                            <div class="flex flex-wrap gap-1">
                                @forelse($pesanan->detailPenyewaan as $detail)
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-white/10 text-white border border-white/5">
                                        {{ $detail->mobil->merk_mobil ?? '-' }}
                                    </span>
                                @empty
                                    <span class="text-gray-500 text-xs">-</span>
                                @endforelse
                            </div>
                        </td>
                        <td class="py-4 px-6 text-green-400 font-bold text-sm">Rp {{ number_format($pesanan->total, 0, ',', '.') }}</td>
                        <td class="py-4 px-6">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium 
                                @if($pesanan->status == 'pending' || $pesanan->status == 'menunggu_verifikasi') bg-red-500/10 text-red-500 border border-red-500/20
                                @elseif($pesanan->status == 'dikonfirmasi') bg-blue-500/10 text-blue-500 border border-blue-500/20
                                @elseif($pesanan->status == 'selesai') bg-green-500/10 text-green-500 border border-green-500/20
                                @else bg-gray-500/10 text-gray-400 border border-gray-500/20 @endif">
                                {{ $pesanan->status_label }}
                            </span>
                        </td>
                        <td class="py-4 px-6 text-center space-x-2">
                             <a href="{{ route('customer.pesanan.show', $pesanan->no_kwitansi) }}" class="inline-flex items-center px-3 py-1.5 bg-blue-500/10 text-blue-400 rounded-lg hover:bg-blue-500/20 transition-colors text-xs font-medium border border-blue-500/20" title="Detail">
                                <i class="fas fa-eye"></i>
                            </a>
                            
                            @if($pesanan->status == 'pending')
                            <button type="button" 
                                    @click="openPaymentModal('{{ $pesanan->no_kwitansi }}', '{{ number_format($pesanan->total, 0, ',', '.') }}', '{{ route('customer.pesanan.bayar', $pesanan->no_kwitansi) }}')"
                                    class="inline-flex items-center px-3 py-1.5 bg-amber-500/10 text-amber-400 rounded-lg hover:bg-amber-500/20 transition-colors text-xs font-medium border border-amber-500/20" title="Upload Bukti Bayar">
                                <i class="fas fa-upload"></i>
                            </button>
                            @endif
                            
                            @if(in_array($pesanan->status, ['pending', 'menunggu_verifikasi']))
                            <form action="{{ route('customer.pesanan.cancel', $pesanan->no_kwitansi) }}" method="POST" class="d-inline inline-block">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="inline-flex items-center px-3 py-1.5 bg-red-500/10 text-red-400 rounded-lg hover:bg-red-500/20 transition-colors text-xs font-medium border border-red-500/20" onclick="return confirm('Yakin batalkan pesanan ini?')" title="Batalkan Pesanan">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="py-12 text-center">
                            <div class="flex flex-col items-center justify-center text-gray-500">
                                <div class="w-16 h-16 bg-white/5 rounded-full flex items-center justify-center mb-3">
                                    <i class="fas fa-inbox text-3xl text-gray-600"></i>
                                </div>
                                <h5 class="text-lg font-medium text-gray-400 mb-1">Belum ada pesanan aktif</h5>
                                <p class="text-sm text-gray-500">Mulai sewa mobil impian Anda sekarang.</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Payment Upload Modal (Alpine.js) -->
    <div x-show="paymentModalOpen" style="display: none;" class="fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
            <!-- Background overlay (removed to prevent dimming) -->

            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

            <!-- Modal panel -->
            <div x-show="paymentModalOpen" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" class="inline-block align-bottom bg-gray-900 border border-white/10 rounded-xl text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg w-full">
                <div class="bg-gradient-to-r from-amber-500 to-orange-600 px-4 py-3 sm:px-6 flex items-center justify-between">
                    <h3 class="text-lg leading-6 font-bold text-white flex items-center gap-2" id="modal-title">
                        <i class="fas fa-upload"></i> Upload Bukti Pembayaran
                    </h3>
                    <button @click="paymentModalOpen = false" class="text-white hover:text-amber-100 transition-colors">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
                
                <form :action="actionRoute" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="px-4 py-5 sm:p-6 space-y-4">
                        <div class="bg-blue-500/10 border border-blue-500/20 rounded-lg p-4">
                            <h4 class="text-sm font-bold text-blue-400 mb-2 flex items-center gap-2"><i class="fas fa-info-circle"></i> Informasi Pembayaran</h4>
                            <p class="text-sm text-blue-300 mb-1">Silakan transfer ke rekening berikut:</p>
                            <p class="text-base font-mono font-bold text-blue-200 bg-blue-500/20 p-2 rounded mb-2 border border-blue-500/20">BCA - 1234567890 a.n. Surya Rental Mobil</p>
                            <div class="flex justify-between items-center border-t border-blue-500/20 pt-2 mt-2">
                                <span class="text-sm text-blue-300">Total Tagihan:</span>
                                <span class="font-bold text-lg text-green-400" x-text="'Rp ' + total"></span>
                            </div>
                        </div>


                        <div>
                            <label class="block text-sm font-medium text-gray-300 mb-2">Upload Bukti Transfer <span class="text-red-500">*</span></label>
                            <div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-dashed border-white/20 rounded-xl hover:border-amber-500 transition-colors bg-black/20">
                                <div class="space-y-1 text-center w-full">
                                    <div id="upload-area">
                                        <i class="fas fa-image text-gray-500 text-3xl mb-3"></i>
                                        <div class="flex text-sm text-gray-400 justify-center">
                                            <label for="bukti_pembayaran" class="relative cursor-pointer bg-white/10 rounded-md font-medium text-amber-500 hover:text-amber-400 focus-within:outline-none focus-within:ring-2 focus-within:ring-offset-2 focus-within:ring-amber-500 px-2">
                                                <span>Upload file</span>
                                                <input id="bukti_pembayaran" name="bukti_pembayaran" type="file" class="sr-only" accept="image/*" required onchange="previewFile(this)">
                                            </label>
                                            <p class="pl-1">atau drag and drop</p>
                                        </div>
                                        <p class="text-xs text-gray-500">PNG, JPG, GIF up to 2MB</p>
                                    </div>
                                    <div id="preview-area" class="hidden space-y-3">
                                        <img id="preview-image" class="mx-auto h-32 w-auto rounded-lg border border-white/20">
                                        <p id="file-name" class="text-sm text-green-400 font-medium"></p>
                                        <button type="button" onclick="clearFile()" class="text-xs text-red-400 hover:text-red-300">
                                            <i class="fas fa-times mr-1"></i> Ganti File
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <script>
                        function previewFile(input) {
                            const file = input.files[0];
                            if (file) {
                                const reader = new FileReader();
                                reader.onload = function(e) {
                                    document.getElementById('preview-image').src = e.target.result;
                                    document.getElementById('file-name').textContent = file.name;
                                    document.getElementById('upload-area').classList.add('hidden');
                                    document.getElementById('preview-area').classList.remove('hidden');
                                };
                                reader.readAsDataURL(file);
                            }
                        }
                        
                        function clearFile() {
                            document.getElementById('bukti_pembayaran').value = '';
                            document.getElementById('upload-area').classList.remove('hidden');
                            document.getElementById('preview-area').classList.add('hidden');
                        }
                        </script>

                    </div>
                
                    <div class="bg-black/20 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse gap-2 border-t border-white/10">
                        <button type="submit" class="w-full inline-flex justify-center rounded-lg border border-transparent shadow-sm px-4 py-2 bg-gradient-to-r from-amber-500 to-orange-600 text-base font-medium text-white hover:from-amber-600 hover:to-orange-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-amber-500 sm:w-auto sm:text-sm">
                            <i class="fas fa-paper-plane mr-2 mt-1"></i> Kirim Bukti
                        </button>
                        <button type="button" @click="paymentModalOpen = false" class="mt-3 w-full inline-flex justify-center rounded-lg border border-white/10 shadow-sm px-4 py-2 bg-white/10 text-base font-medium text-gray-300 hover:bg-white/20 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:mt-0 sm:w-auto sm:text-sm">
                            Batal
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
