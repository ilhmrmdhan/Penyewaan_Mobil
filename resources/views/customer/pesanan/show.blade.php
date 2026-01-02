@extends('layouts.modern-dashboard')

@section('title', 'Detail Pesanan - Surya Rental Mobil')

@section('content')
<div class="space-y-6">
    <!-- Page Header -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-white">Detail Pesanan: <span class="text-amber-400 font-mono">{{ $pesanan->no_kwitansi }}</span></h1>
            <p class="text-gray-400 text-sm">Informasi lengkap pesanan Anda.</p>
        </div>
        <div class="mt-4 md:mt-0 flex gap-2">
            @php
                $backUrl = route('customer.pesanan');
                if (request()->query('from') == 'riwayat') {
                    $backUrl = route('customer.riwayat');
                }
            @endphp
            <a href="{{ $backUrl }}" class="px-4 py-2 bg-white/10 border border-white/10 rounded-lg text-gray-300 font-medium hover:bg-white/20 transition-colors flex items-center gap-2">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
            @if($pesanan->status == 'selesai')
            <a href="{{ route('customer.pesanan.cetak', $pesanan->no_kwitansi) }}" target="_blank" class="px-4 py-2 bg-amber-500/10 text-amber-400 border border-amber-500/20 rounded-lg font-medium hover:bg-amber-500/20 transition-colors flex items-center gap-2">
                <i class="fas fa-print"></i> Cetak Kwitansi
            </a>
            @endif
            @if(in_array($pesanan->status, ['pending', 'menunggu_verifikasi']))
            <form action="{{ route('customer.pesanan.cancel', $pesanan->no_kwitansi) }}" method="POST" class="inline-block">
                @csrf
                @method('PATCH')
                <button type="submit" class="px-4 py-2 bg-red-500/10 text-red-400 border border-red-500/20 rounded-lg font-medium hover:bg-red-500/20 transition-colors flex items-center gap-2" onclick="return confirm('Yakin batalkan pesanan ini?')">
                    <i class="fas fa-trash"></i> Batalkan Pesanan
                </button>
            </form>
            @endif
        </div>
    </div>

    <!-- Info Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Main Info -->
        <div class="col-span-1 lg:col-span-2 space-y-6">
            <!-- Customer Info -->
            <div class="bg-white/5 backdrop-blur-xl rounded-xl shadow-xl border border-white/10 p-6">
                <h3 class="text-lg font-bold text-white mb-4 flex items-center gap-2">
                    <i class="fas fa-receipt text-amber-500"></i> Informasi Pesanan
                </h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs text-gray-400 uppercase tracking-wider mb-1">No Kwitansi</label>
                        <p class="font-mono font-medium text-white bg-white/10 px-3 py-2 rounded-lg border border-white/5">{{ $pesanan->no_kwitansi }}</p>
                    </div>
                    <div>
                        <label class="block text-xs text-gray-400 uppercase tracking-wider mb-1">Customer</label>
                        <p class="font-medium text-white bg-white/10 px-3 py-2 rounded-lg border border-white/5">{{ $pesanan->user->name ?? 'N/A' }}</p>
                    </div>
                    <div>
                        <label class="block text-xs text-gray-400 uppercase tracking-wider mb-1">Tanggal Transaksi</label>
                        <p class="font-medium text-white bg-white/10 px-3 py-2 rounded-lg border border-white/5">{{ $pesanan->tanggal_transaksi->format('d/m/Y') }}</p>
                    </div>
                    <div>
                        <label class="block text-xs text-gray-400 uppercase tracking-wider mb-1">Total</label>
                        <p class="font-bold text-green-400 bg-green-500/10 px-3 py-2 rounded-lg border border-green-500/20">Rp {{ number_format($total, 0, ',', '.') }}</p>
                    </div>
                    <div>
                        <label class="block text-xs text-gray-400 uppercase tracking-wider mb-1">Status</label>
                        <div class="mt-1">
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium 
                                @if(str_contains($pesanan->status_badge, 'success')) bg-green-500/10 text-green-400 border border-green-500/20
                                @elseif(str_contains($pesanan->status_badge, 'warning')) bg-yellow-500/10 text-yellow-400 border border-yellow-500/20
                                @elseif(str_contains($pesanan->status_badge, 'danger')) bg-red-500/10 text-red-400 border border-red-500/20
                                @else bg-blue-500/10 text-blue-400 border border-blue-500/20 @endif">
                                {{ $pesanan->status_label }}
                            </span>
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs text-gray-400 uppercase tracking-wider mb-1">Keterangan</label>
                        <p class="text-gray-300 italic bg-white/10 px-3 py-2 rounded-lg border border-white/5">{{ $pesanan->keterangan ?? 'Penyewaan Mobil' }}</p>
                    </div>
                </div>
            </div>

            <!-- Detail Items Table -->
            <div class="bg-white/5 backdrop-blur-xl rounded-xl shadow-xl border border-white/10 overflow-hidden">
                <div class="p-4 border-b border-white/10 bg-white/5">
                    <h3 class="text-lg font-bold text-white flex items-center gap-2">
                        <i class="fas fa-car text-amber-500"></i> Detail Mobil
                    </h3>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="text-xs text-gray-400 uppercase border-b border-white/10">
                                <th class="py-3 px-4">Mobil</th>
                                <th class="py-3 px-4">Waktu Sewa</th>
                                <th class="py-3 px-4">Jadwal</th>
                                <th class="py-3 px-4 text-right">Jumlah</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-white/5">
                            @foreach($pesanan->detailPenyewaan as $detail)
                            <tr class="hover:bg-white/5 transition-colors">
                                <td class="py-3 px-4">
                                    <div class="font-medium text-white">{{ $detail->mobil->merk_mobil }}</div>
                                    <div class="text-xs text-gray-400">{{ $detail->no_polisi }}</div>
                                    <div class="text-xs text-gray-500 mt-0.5">Rp {{ number_format($detail->mobil->harga_sewa, 0, ',', '.') }}/hari</div>
                                </td>
                                <td class="py-3 px-4">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-blue-500/10 text-blue-400 border border-blue-500/20">
                                        {{ $detail->waktu_sewa }} Hari
                                    </span>
                                </td>
                                <td class="py-3 px-4 text-sm text-gray-400">
                                    <div><i class="fas fa-calendar-alt text-gray-500 mr-1"></i> {{ $detail->tanggal_pinjam->format('d/m/Y') }} - {{ $detail->tanggal_kembali->format('d/m/Y') }}</div>
                                    <div class="mt-1"><i class="fas fa-clock text-gray-500 mr-1"></i> {{ $detail->jam_sewa }} - {{ $detail->jam_kembali }}</div>
                                </td>
                                <td class="py-3 px-4 text-right font-medium text-white">
                                    Rp {{ number_format($detail->jumlah, 0, ',', '.') }}
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                        <tfoot class="bg-white/5">
                            <tr>
                                <td colspan="3" class="py-3 px-4 text-right font-bold text-gray-300 uppercase text-xs tracking-wider">Total Pembayaran</td>
                                <td class="py-3 px-4 text-right font-bold text-green-400 text-lg">Rp {{ number_format($total, 0, ',', '.') }}</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>

        <!-- Payment Actions Sidebar -->
        <div class="col-span-1">
            @if($pesanan->status == 'pending')
            <div class="bg-white/5 backdrop-blur-xl rounded-xl shadow-xl border border-white/10 overflow-hidden sticky top-6">
                <div class="p-4 border-b border-white/10 bg-amber-500 text-white">
                    <h3 class="text-lg font-bold flex items-center gap-2">
                        <i class="fas fa-credit-card"></i> Pembayaran
                    </h3>
                </div>
                <div class="p-6 space-y-6">
                    <div class="bg-blue-500/10 border border-blue-500/20 rounded-lg p-4">
                        <h4 class="text-sm font-bold text-blue-400 mb-2 flex items-center gap-2"><i class="fas fa-university"></i> Info Transfer</h4>
                        <p class="text-xs text-blue-300 mb-2">Transfer total tagihan ke rekening di bawah ini:</p>
                        <div class="bg-white/10 p-3 rounded border border-blue-500/20 mb-2">
                            <p class="font-bold text-white text-lg">1234567890</p>
                            <p class="text-xs text-gray-400">BCA - Surya Rental Mobil</p>
                        </div>
                        <div class="flex justify-between items-center pt-1">
                            <span class="text-sm text-blue-300 font-medium">Total:</span>
                            <span class="font-bold text-green-400">Rp {{ number_format($total, 0, ',', '.') }}</span>
                        </div>
                    </div>

                    <form action="{{ route('customer.pesanan.bayar', $pesanan->no_kwitansi) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-300 mb-2">Upload Bukti Transfer</label>
                                <div class="relative group">
                                    <div class="flex justify-center px-6 pt-5 pb-6 border-2 border-white/20 border-dashed rounded-xl hover:border-amber-500 transition-colors bg-white/5">
                                        <div class="space-y-1 text-center w-full">
                                            <div id="upload-area">
                                                <i class="fas fa-cloud-upload-alt text-gray-400 text-3xl mb-2 group-hover:text-amber-500 transition-colors"></i>
                                                <div class="text-xs text-gray-400">
                                                    <label for="bukti_pembayaran" class="relative cursor-pointer bg-white/10 rounded px-2 py-1 font-medium text-amber-400 hover:text-amber-300">
                                                        <span>Klik untuk upload</span>
                                                        <input id="bukti_pembayaran" name="bukti_pembayaran" type="file" class="sr-only" accept="image/*" required onchange="previewFile(this)">
                                                    </label>
                                                    <p class="mt-1">atau drag and drop</p>
                                                </div>
                                                <p class="text-xs text-gray-500 mt-1">PNG, JPG, GIF up to 2MB</p>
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
                                    @error('bukti_pembayaran')
                                        <p class="mt-1 text-xs text-red-400">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>
                            
                            <button type="submit" class="w-full py-2.5 bg-green-600 text-white rounded-xl font-bold hover:bg-green-700 shadow-md transition-all flex items-center justify-center gap-2">
                                <i class="fas fa-paper-plane"></i> Kirim Bukti Bayar
                            </button>
                        </div>
                    </form>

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
            </div>
            @elseif($pesanan->bukti_pembayaran)
            <div class="bg-white/5 backdrop-blur-xl rounded-xl shadow-xl border border-white/10 overflow-hidden sticky top-6">
                <div class="p-4 border-b border-white/10 bg-green-500 text-white">
                    <h3 class="text-lg font-bold flex items-center gap-2">
                        <i class="fas fa-file-image"></i> Bukti Pembayaran
                    </h3>
                </div>
                <div class="p-6">
                    <div class="rounded-lg overflow-hidden border border-white/10 shadow-sm relative group mb-4">
                        <img src="{{ asset($pesanan->bukti_pembayaran) }}" alt="Bukti Pembayaran" class="w-full h-auto object-cover transform hover:scale-105 transition-transform duration-500 cursor-pointer" onclick="window.open(this.src)">
                        <div class="absolute inset-0 bg-black/0 group-hover:bg-black/10 transition-colors pointer-events-none"></div>
                    </div>
                    @if($pesanan->tanggal_bayar)
                        <p class="text-sm text-center text-gray-400 mb-4">Diupload pada: <span class="font-medium text-gray-300">{{ $pesanan->tanggal_bayar->format('d/m/Y H:i') }}</span></p>
                    @endif
                    
                    @if($pesanan->status == 'menunggu_verifikasi')
                        <div class="p-3 bg-amber-500/10 text-amber-400 text-sm rounded-lg text-center border border-amber-500/20 mb-4">
                            <i class="fas fa-clock mr-1"></i> Sedang menunggu verifikasi admin.
                        </div>
                        
                        {{-- Allow re-upload while waiting for verification --}}
                        <form action="{{ route('customer.pesanan.bayar', $pesanan->no_kwitansi) }}" method="POST" enctype="multipart/form-data" class="mt-4" id="uploadForm">
                            @csrf
                            <div class="space-y-3">
                                <label class="block text-sm font-medium text-gray-300">Ganti Bukti Transfer</label>
                                
                                {{-- Image Preview (shows new selected only) --}}
                                <div id="imagePreviewContainer" class="hidden rounded-lg overflow-hidden border border-white/10 mb-3">
                                    <img id="paymentPreview" class="w-full h-auto object-cover">
                                </div>
                                
                                <div class="relative group">
                                    <input type="file" id="edit_bukti_pembayaran" name="bukti_pembayaran" class="hidden" accept="image/*" required onchange="previewNewPayment(this)">
                                    <label for="edit_bukti_pembayaran" class="block w-full px-4 py-2 bg-white/10 border border-white/20 rounded-lg text-sm text-gray-300 hover:bg-white/20 transition-colors cursor-pointer text-center">
                                        <i class="fas fa-upload mr-2"></i>Pilih File Baru
                                    </label>
                                </div>
                                
                                <button type="submit" id="submitBtn" style="display: none;" class="w-full py-2 bg-green-600 text-white rounded-lg font-bold hover:bg-green-700 shadow-md transition-all flex items-center justify-center gap-2">
                                    <i class="fas fa-paper-plane"></i> Kirim Bukti Pembayaran
                                </button>
                            </div>
                        </form>
                        
                        <script>
                        function previewNewPayment(input) {
                            const file = input.files[0];
                            if (file) {
                                const reader = new FileReader();
                                reader.onload = function(e) {
                                    document.getElementById('paymentPreview').src = e.target.result;
                                    document.getElementById('imagePreviewContainer').classList.remove('hidden');
                                    document.getElementById('imagePreviewContainer').classList.add('border-green-500/50');
                                    document.getElementById('submitBtn').style.display = 'flex';
                                };
                                reader.readAsDataURL(file);
                            }
                        }
                        </script>
                    @elseif($pesanan->status == 'dikonfirmasi' || $pesanan->status == 'selesai')
                        <div class="p-3 bg-green-500/10 text-green-400 text-sm rounded-lg text-center border border-green-500/20">
                            <i class="fas fa-check-circle mr-1"></i> Pembayaran Terverifikasi.
                        </div>
                    @endif
                </div>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
