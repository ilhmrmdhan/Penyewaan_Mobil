@extends('layouts.modern-dashboard')

@section('title', 'Detail Sewa - Surya Rental Mobil')

@section('content')
<div class="space-y-6">
    <!-- Page Header -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-white">Detail Sewa: <span class="text-amber-600 font-mono">{{ $sewa->no_kwitansi }}</span></h1>
            <p class="text-gray-400 text-sm">Informasi lengkap transaksi penyewaan.</p>
        </div>
        <div class="mt-4 md:mt-0 flex gap-2">
            @php
                $backUrl = route('sewa.index');
                if (request()->query('from') == 'riwayat') {
                    $backUrl = route('sewa.riwayat');
                }
            @endphp
            <a href="{{ $backUrl }}" class="px-4 py-2 bg-white/10 border border-white/10 rounded-lg text-gray-300 font-medium hover:bg-white/5 transition-colors flex items-center gap-2">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
            @if($sewa->status == 'selesai')
            <a href="{{ route('sewa.cetak', $sewa->no_kwitansi) }}" target="_blank" class="px-4 py-2 bg-amber-500/10 text-amber-400 border border-amber-500/20 rounded-lg font-medium hover:bg-amber-500/20 transition-colors flex items-center gap-2">
                <i class="fas fa-print"></i> Cetak Kwitansi
            </a>
            @endif
            @if(in_array($sewa->status, ['pending', 'menunggu_verifikasi', 'dikonfirmasi']))
            <form action="{{ route('sewa.updateStatus', $sewa->no_kwitansi) }}" method="POST" class="inline-block">
                @csrf
                @method('PATCH')
                <input type="hidden" name="status" value="dibatalkan">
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
                    <i class="fas fa-clipboard-list text-amber-500"></i> Detail Pesanan
                </h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs text-gray-400 uppercase tracking-wider mb-1">No Kwitansi</label>
                        <p class="font-mono font-medium text-white bg-white/10 px-3 py-2 rounded-lg border border-white/5">{{ $sewa->no_kwitansi }}</p>
                    </div>
                    <div>
                        <label class="block text-xs text-gray-400 uppercase tracking-wider mb-1">Customer</label>
                        <p class="font-medium text-white bg-white/10 px-3 py-2 rounded-lg border border-white/5">{{ $sewa->user->name ?? 'N/A' }}</p>
                    </div>
                    <div>
                        <label class="block text-xs text-gray-400 uppercase tracking-wider mb-1">Tanggal Transaksi</label>
                        <p class="font-medium text-white bg-white/10 px-3 py-2 rounded-lg border border-white/5">{{ $sewa->tanggal_transaksi->format('d/m/Y') }}</p>
                    </div>
                    <div>
                        <label class="block text-xs text-gray-400 uppercase tracking-wider mb-1">Total</label>
                        <p class="font-bold text-green-400 bg-green-500/10 px-3 py-2 rounded-lg border border-green-500/20">Rp {{ number_format($total, 0, ',', '.') }}</p>
                    </div>
                    <div>
                        <label class="block text-xs text-gray-400 uppercase tracking-wider mb-1">Status</label>
                        <div class="mt-1">
                            <form action="{{ route('sewa.updateStatus', $sewa->no_kwitansi) }}" method="POST" class="inline-block">
                                @csrf
                                @method('PATCH')
                                <select name="status" class="text-sm px-3 py-1.5 rounded-full font-medium border focus:outline-none focus:ring-2 focus:ring-amber-500/50 transition-colors cursor-pointer
                                    @if($sewa->status == 'pending' || $sewa->status == 'menunggu_verifikasi') bg-red-500/10 text-red-400 border-red-500/20 hover:bg-red-500/20
                                    @elseif($sewa->status == 'dikonfirmasi') bg-blue-500/10 text-blue-400 border-blue-500/20 hover:bg-blue-500/20
                                    @elseif($sewa->status == 'selesai') bg-green-500/10 text-green-400 border-green-500/20 hover:bg-green-500/20
                                    @else bg-gray-500/10 text-gray-400 border-gray-500/20 hover:bg-gray-500/20 @endif" 
                                    onchange="if(confirm('Update status pesanan ini?')) this.form.submit();">
                                    <option value="pending" class="bg-gray-900 text-white" {{ $sewa->status == 'pending' ? 'selected' : '' }}>Menunggu Bayar</option>
                                    <option value="menunggu_verifikasi" class="bg-gray-900 text-white" {{ $sewa->status == 'menunggu_verifikasi' ? 'selected' : '' }}>Menunggu Verifikasi</option>
                                    <option value="dikonfirmasi" class="bg-gray-900 text-white" {{ $sewa->status == 'dikonfirmasi' ? 'selected' : '' }}>Dikonfirmasi</option>
                                    <option value="selesai" class="bg-gray-900 text-white" {{ $sewa->status == 'selesai' ? 'selected' : '' }}>Selesai</option>
                                    <option value="dibatalkan" class="bg-gray-900 text-white" {{ $sewa->status == 'dibatalkan' ? 'selected' : '' }}>Dibatalkan</option>
                                </select>
                            </form>
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs text-gray-400 uppercase tracking-wider mb-1">Keterangan</label>
                        <p class="text-gray-300 italic bg-white/10 px-3 py-2 rounded-lg border border-white/5">{{ $sewa->keterangan }}</p>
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
                            @foreach($sewa->detailPenyewaan as $detail)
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

        <!-- Sidebar: Payment Proof -->
        <div class="col-span-1">
            <div class="bg-white/5 backdrop-blur-xl rounded-xl shadow-xl border border-white/10 overflow-hidden sticky top-6">
                @if($sewa->bukti_pembayaran && $sewa->status != 'pending')
                    <div class="p-4 border-b border-white/10 bg-green-500 text-white">
                        <h3 class="text-lg font-bold flex items-center gap-2">
                            <i class="fas fa-file-image"></i> Bukti Pembayaran
                        </h3>
                    </div>
                    <div class="p-6">
                        <div class="rounded-lg overflow-hidden border border-white/10 shadow-sm relative group mb-4">
                            <img src="{{ asset($sewa->bukti_pembayaran) }}" alt="Bukti Pembayaran" class="w-full h-auto object-cover transform hover:scale-105 transition-transform duration-500 cursor-pointer" onclick="window.open(this. src)">
                            <div class="absolute inset-0 bg-black/0 group-hover:bg-black/10 transition-colors pointer-events-none"></div>
                        </div>
                        
                        <div class="space-y-3 mb-6">
                            <div class="flex justify-between text-sm">
                                <span class="text-gray-400">Diupload pada</span>
                                <span class="font-medium text-white">{{ $sewa->tanggal_bayar ? $sewa->tanggal_bayar->format('d/m/Y H:i') : '-' }}</span>
                            </div>
                            @if($sewa->status == 'menunggu_verifikasi')
                            <div class="bg-amber-500/10 border border-amber-500/20 rounded-lg p-3">
                                <p class="text-amber-400 font-bold text-sm flex items-center gap-2">
                                    <i class="fas fa-clock"></i> Menunggu Verifikasi
                                </p>
                            </div>
                            @else
                            <div class="bg-green-500/10 border border-green-500/20 rounded-lg p-3">
                                <p class="text-green-400 font-bold text-sm flex items-center gap-2">
                                    <i class="fas fa-check-circle"></i> Pembayaran Terverifikasi.
                                </p>
                            </div>
                            @endif
                        </div>

                        {{-- Admin Action: Verify or Edit Payment --}}
                        <div class="space-y-4">
                            @if($sewa->status == 'menunggu_verifikasi')
                            <form action="{{ route('sewa.updateStatus', $sewa->no_kwitansi) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="status" value="dikonfirmasi">
                                <button type="submit" class="w-full py-2.5 bg-green-600 text-white rounded-xl font-bold hover:bg-green-700 shadow-md transition-all flex items-center justify-center gap-2" onclick="return confirm('Verifikasi pembayaran dan konfirmasi pesanan ini?')">
                                    <i class="fas fa-check-circle"></i> Verifikasi Pembayaran
                                </button>
                            </form>
                            @endif

                            {{-- Allow Admin to Re-upload/Edit Payment Proof --}}
                            <form action="{{ route('sewa.uploadBukti', $sewa->no_kwitansi) }}" method="POST" enctype="multipart/form-data" class="mt-4" id="adminEditForm">
                                @csrf
                                <div class="space-y-3">
                                    <label class="block text-sm font-medium text-gray-300">Ganti Bukti Transfer</label>
                                    
                                    {{-- Image Preview (shows new selected only) --}}
                                    <div id="adminImagePreviewContainer" class="hidden rounded-lg overflow-hidden border border-white/10 mb-3">
                                        <img id="adminPaymentPreview" class="w-full h-auto object-cover">
                                    </div>
                                    
                                    <div class="relative group">
                                        <input type="file" id="admin_edit_bukti" name="bukti_pembayaran" class="hidden" accept="image/*" required onchange="previewAdminNewPayment(this)">
                                        <label for="admin_edit_bukti" class="block w-full px-4 py-2 bg-white/10 border border-white/20 rounded-lg text-sm text-gray-300 hover:bg-white/20 transition-colors cursor-pointer text-center">
                                            <i class="fas fa-upload mr-2"></i>Pilih File Baru
                                        </label>
                                    </div>
                                    
                                    <button type="submit" id="adminEditSubmitBtn" style="display: none;" class="w-full py-2 bg-green-600 text-white rounded-lg font-bold hover:bg-green-700 shadow-md transition-all flex items-center justify-center gap-2">
                                        <i class="fas fa-paper-plane"></i> Kirim Bukti Pembayaran
                                    </button>
                                </div>
                            </form>
                            
                            <script>
                            function previewAdminNewPayment(input) {
                                const file = input.files[0];
                                if (file) {
                                    const reader = new FileReader();
                                    reader.onload = function(e) {
                                        document.getElementById('adminPaymentPreview').src = e.target.result;
                                        document.getElementById('adminImagePreviewContainer').classList.remove('hidden');
                                        document.getElementById('adminImagePreviewContainer').classList.add('border-green-500/50');
                                        document.getElementById('adminEditSubmitBtn').style.display = 'flex';
                                    };
                                    reader.readAsDataURL(file);
                                }
                            }
                            </script>
                        </div>
                    </div>
                @elseif($sewa->status == 'pending')
                    <div class="p-4 border-b border-white/10 bg-white/5">
                        <h3 class="text-lg font-bold text-white flex items-center gap-2">
                            <i class="fas fa-file-invoice-dollar text-amber-500"></i> Pembayaran
                        </h3>
                    </div>
                    <div class="p-6">
                        <div class="text-center py-4 mb-4">
                            <div class="w-16 h-16 bg-amber-500/10 rounded-full flex items-center justify-center mx-auto mb-3 border border-amber-500/20">
                                <i class="fas fa-clock text-amber-400 text-2xl"></i>
                            </div>
                            <p class="text-gray-300 font-medium mb-1">Menunggu Pembayaran</p>
                            <p class="text-xs text-gray-500">Customer belum mengupload bukti pembayaran.</p>
                        </div>
                        
                        <!-- Admin can upload payment on behalf of customer -->
                        <div class="border-t border-white/10 pt-4">
                            <p class="text-sm text-gray-400 mb-3">Upload bukti pembayaran (oleh Admin):</p>
                            <form action="{{ route('sewa.uploadBukti', $sewa->no_kwitansi) }}" method="POST" enctype="multipart/form-data" id="adminUploadForm">
                                @csrf
                                <div class="space-y-4">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-300 mb-2">Upload Bukti Transfer</label>
                                        <div class="relative group">
                                            <div class="flex justify-center px-6 pt-5 pb-6 border-2 border-white/20 border-dashed rounded-xl hover:border-amber-500 transition-colors bg-white/5">
                                                <div class="space-y-1 text-center w-full">
                                                    <div id="adminUploadArea">
                                                        <i class="fas fa-cloud-upload-alt text-gray-400 text-3xl mb-2 group-hover:text-amber-500 transition-colors"></i>
                                                        <div class="text-xs text-gray-400">
                                                            <label for="admin_bukti" class="relative cursor-pointer bg-white/10 rounded px-2 py-1 font-medium text-amber-400 hover:text-amber-300">
                                                                <span>Klik untuk upload</span>
                                                                <input id="admin_bukti" name="bukti_pembayaran" type="file" class="sr-only" accept="image/*" required onchange="previewAdminUpload(this)">
                                                            </label>
                                                            <p class="mt-1">atau drag and drop</p>
                                                        </div>
                                                        <p class="text-xs text-gray-500 mt-1">PNG, JPG, GIF up to 2MB</p>
                                                    </div>
                                                    <div id="adminPreviewArea" class="hidden space-y-3">
                                                        <img id="adminPreviewImg" class="mx-auto h-32 w-auto rounded-lg border border-white/20">
                                                        <p id="adminFileName" class="text-sm text-green-400 font-medium"></p>
                                                        <button type="button" onclick="clearAdminFile()" class="text-xs text-red-400 hover:text-red-300">
                                                            <i class="fas fa-times mr-1"></i> Ganti File
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <button type="submit" id="adminSubmitBtn" style="display: none;" class="w-full py-2.5 bg-green-600 text-white rounded-xl font-bold hover:bg-green-700 shadow-md transition-all flex items-center justify-center gap-2">
                                        <i class="fas fa-paper-plane"></i> Kirim Bukti Bayar
                                    </button>
                                </div>
                            </form>
                            <script>
                            function previewAdminUpload(input) {
                                const file = input.files[0];
                                if (file) {
                                    const reader = new FileReader();
                                    reader.onload = function(e) {
                                        document.getElementById('adminPreviewImg').src = e.target.result;
                                        document.getElementById('adminFileName').textContent = file.name;
                                        document.getElementById('adminUploadArea').classList.add('hidden');
                                        document.getElementById('adminPreviewArea').classList.remove('hidden');
                                        document.getElementById('adminSubmitBtn').style.display = 'flex';
                                    };
                                    reader.readAsDataURL(file);
                                }
                            }
                            
                            function clearAdminFile() {
                                document.getElementById('admin_bukti').value = '';
                                document.getElementById('adminUploadArea').classList.remove('hidden');
                                document.getElementById('adminPreviewArea').classList.add('hidden');
                                document.getElementById('adminSubmitBtn').style.display = 'none';
                            }
                            </script>
                        </div>
                    </div>
                @else
                    <div class="p-4 border-b border-white/10 bg-white/5">
                        <h3 class="text-lg font-bold text-white flex items-center gap-2">
                            <i class="fas fa-file-invoice-dollar text-amber-500"></i> Pembayaran
                        </h3>
                    </div>
                    <div class="p-6">
                        <div class="text-center py-6">
                            <p class="text-gray-400 italic">Tidak ada bukti pembayaran</p>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>

</div>
@endsection
