@extends('layouts.modern-dashboard')

@section('title', 'Ubah Mobil - Surya Rental Mobil')

@section('content')
<div class="max-w-3xl mx-auto">
    <!-- Page Header -->
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-white">Ubah Mobil</h1>
        <div class="flex items-center gap-2 text-sm text-gray-400 mt-1">
            <a href="{{ route('admin.dashboard') }}" class="hover:text-amber-400">Dashboard</a>
            <span>/</span>
            <a href="{{ route('mobil.index') }}" class="hover:text-amber-400">Mobil</a>
            <span>/</span>
            <span class="text-white">Ubah</span>
        </div>
    </div>

    <!-- Form Card -->
    <div class="bg-white/5 backdrop-blur-xl rounded-2xl shadow-xl border border-white/10 overflow-hidden">
        <div class="p-6 border-b border-white/10 bg-white/5">
            <h3 class="text-lg font-bold text-white flex items-center gap-2">
                <i class="fas fa-car text-amber-400"></i> Form Ubah Mobil
            </h3>
        </div>
        
        <form action="{{ route('mobil.update', $mobil->no_polisi) }}" method="POST" enctype="multipart/form-data" class="p-6 space-y-6">
            @csrf
            @method('PUT')
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- No Polisi (Readonly) -->
                <div>
                    <label for="no_polisi" class="block text-sm font-medium text-gray-300 mb-1">No Polisi</label>
                    <input type="text" id="no_polisi" class="input-field w-full bg-white/5 text-gray-500 cursor-not-allowed" value="{{ $mobil->no_polisi }}" readonly>
                </div>

                <!-- Merk Mobil -->
                <div>
                    <label for="merk_mobil" class="block text-sm font-medium text-gray-300 mb-1">Merk Mobil <span class="text-red-500">*</span></label>
                    <input type="text" name="merk_mobil" id="merk_mobil" class="input-field w-full @error('merk_mobil') border-red-500 @enderror" 
                           placeholder="Contoh: Toyota Avanza" value="{{ old('merk_mobil', $mobil->merk_mobil) }}" required>
                    @error('merk_mobil')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Bahan Bakar -->
                <div>
                    <label for="bahan_bakar" class="block text-sm font-medium text-gray-300 mb-1">Bahan Bakar <span class="text-red-500">*</span></label>
                    <select name="bahan_bakar" id="bahan_bakar" class="input-field w-full @error('bahan_bakar') border-red-500 @enderror" required>
                        <option value="">Pilih Bahan Bakar</option>
                        <option value="Bensin" {{ old('bahan_bakar', $mobil->bahan_bakar) == 'Bensin' ? 'selected' : '' }} class="bg-gray-900">Bensin</option>
                        <option value="Diesel" {{ old('bahan_bakar', $mobil->bahan_bakar) == 'Diesel' ? 'selected' : '' }} class="bg-gray-900">Diesel</option>
                        <option value="Listrik" {{ old('bahan_bakar', $mobil->bahan_bakar) == 'Listrik' ? 'selected' : '' }} class="bg-gray-900">Listrik</option>
                    </select>
                    @error('bahan_bakar')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Transmisi -->
                <div>
                    <label for="transmisi" class="block text-sm font-medium text-gray-300 mb-1">Transmisi <span class="text-red-500">*</span></label>
                    <div class="flex gap-4 mt-2">
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="radio" name="transmisi" value="Manual" class="text-amber-500 focus:ring-amber-500" {{ old('transmisi', $mobil->transmisi) == 'Manual' ? 'checked' : '' }} required>
                            <span class="text-white">Manual</span>
                        </label>
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="radio" name="transmisi" value="Automatic" class="text-amber-500 focus:ring-amber-500" {{ old('transmisi', $mobil->transmisi) == 'Automatic' ? 'checked' : '' }} required>
                            <span class="text-white">Automatic</span>
                        </label>
                    </div>
                    @error('transmisi')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Status -->
                <div>
                    <label for="status" class="block text-sm font-medium text-gray-300 mb-1">Status</label>
                    <select name="status" id="status" class="input-field w-full">
                        <option value="tersedia" class="bg-gray-900 text-white" {{ old('status', $mobil->status) == 'tersedia' ? 'selected' : '' }}>Tersedia</option>
                        <option value="disewa" class="bg-gray-900 text-white" {{ old('status', $mobil->status) == 'disewa' ? 'selected' : '' }}>Disewa</option>
                        <option value="maintenance" class="bg-gray-900 text-white" {{ old('status', $mobil->status) == 'maintenance' ? 'selected' : '' }}>Maintenance</option>
                    </select>
                </div>

                <!-- Harga Sewa -->
                <div class="md:col-span-2">
                    <label for="harga_sewa" class="block text-sm font-medium text-gray-300 mb-1">Harga Sewa (per hari) <span class="text-red-500">*</span></label>
                    <div class="relative rounded-md shadow-sm">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <span class="text-gray-400 sm:text-sm">Rp</span>
                        </div>
                        <input type="number" name="harga_sewa" id="harga_sewa" class="input-field pl-10 w-full @error('harga_sewa') border-red-500 @enderror" 
                               placeholder="Contoh: 350000" value="{{ old('harga_sewa', $mobil->harga_sewa) }}" required>
                    </div>
                    @error('harga_sewa')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Bahan Bakar -->
                <div>
                    <label for="bahan_bakar" class="block text-sm font-medium text-gray-300 mb-1">Bahan Bakar <span class="text-red-500">*</span></label>
                    <select name="bahan_bakar" id="bahan_bakar" class="input-field w-full @error('bahan_bakar') border-red-500 @enderror" required>
                        <option value="Bensin" class="bg-gray-900 text-white" {{ old('bahan_bakar', $mobil->bahan_bakar) == 'Bensin' ? 'selected' : '' }}>Bensin</option>
                        <option value="Diesel" class="bg-gray-900 text-white" {{ old('bahan_bakar', $mobil->bahan_bakar) == 'Diesel' ? 'selected' : '' }}>Diesel</option>
                        <option value="Listrik" class="bg-gray-900 text-white" {{ old('bahan_bakar', $mobil->bahan_bakar) == 'Listrik' ? 'selected' : '' }}>Listrik</option>
                    </select>
                    @error('bahan_bakar')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Transmisi -->
                <div>
                    <label for="transmisi" class="block text-sm font-medium text-gray-300 mb-1">Transmisi <span class="text-red-500">*</span></label>
                    <select name="transmisi" id="transmisi" class="input-field w-full @error('transmisi') border-red-500 @enderror" required>
                        <option value="Manual" class="bg-gray-900 text-white" {{ old('transmisi', $mobil->transmisi) == 'Manual' ? 'selected' : '' }}>Manual</option>
                        <option value="Automatic" class="bg-gray-900 text-white" {{ old('transmisi', $mobil->transmisi) == 'Automatic' ? 'selected' : '' }}>Automatic</option>
                    </select>
                    @error('transmisi')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Gambar Mobil -->
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-300 mb-2">Gambar Mobil</label>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Current Image -->
                        @if($mobil->gambar)
                        <div>
                            <p class="text-xs text-gray-400 mb-2">Gambar Saat Ini:</p>
                            <div class="relative inline-block group">
                                <img src="{{ asset($mobil->gambar) }}" alt="Current Image" class="h-48 w-auto rounded-lg shadow-lg border-2 border-white/20">
                                <div class="absolute inset-0 bg-black/50 opacity-0 group-hover:opacity-100 transition-opacity rounded-lg flex items-center justify-center">
                                    <button type="button" onclick="window.open('{{ asset($mobil->gambar) }}')" class="bg-white/90 hover:bg-white text-gray-900 px-4 py-2 rounded-lg font-medium transition-colors">
                                        <i class="fas fa-search-plus mr-2"></i> Lihat Besar
                                    </button>
                                </div>
                            </div>
                        </div>
                        @endif
                        
                        <!-- Upload New Image -->
                        <div class="@if(!$mobil->gambar) md:col-span-2 @endif">
                            <p class="text-xs text-gray-400 mb-2">Upload Gambar Baru (Opsional):</p>
                            <div class="relative group">
                                <div class="flex justify-center px-6 pt-5 pb-6 border-2 border-white/20 border-dashed rounded-xl hover:border-amber-500 transition-colors bg-white/5 h-full">
                                    <div class="space-y-1 text-center w-full">
                                        <div id="uploadAreaEdit">
                                            <i class="fas fa-cloud-upload-alt text-gray-400 text-3xl mb-2 group-hover:text-amber-500 transition-colors"></i>
                                            <div class="text-xs text-gray-400">
                                                <label for="gambar" class="relative cursor-pointer bg-white/10 rounded px-2 py-1 font-medium text-amber-400 hover:text-amber-300">
                                                    <span>Klik untuk upload</span>
                                                    <input id="gambar" name="gambar" type="file" class="sr-only" accept="image/*" onchange="previewEditCarImage(this)">
                                                </label>
                                                <p class="mt-1">atau drag and drop</p>
                                            </div>
                                            <p class="text-xs text-gray-500 mt-1">Biarkan kosong jika tidak ingin mengubah</p>
                                        </div>
                                        <div id="previewAreaEdit" class="hidden space-y-3">
                                            <div class="relative inline-block">
                                                <img id="newImagePreview" class="mx-auto h-48 w-auto rounded-lg border-2 border-green-500/50 shadow-lg">
                                                <div class="absolute top-2 right-2">
                                                    <button type="button" onclick="clearEditCarImage()" class="bg-red-500/90 hover:bg-red-600 text-white p-2 rounded-full shadow-lg transition-all">
                                                        <i class="fas fa-times"></i>
                                                    </button>
                                                </div>
                                            </div>
                                            <p id="fileNameEdit" class="text-sm text-green-400 font-medium"></p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    @error('gambar')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>
                
                <script>
                function previewEditCarImage(input) {
                    if (input.files && input.files[0]) {
                        const reader = new FileReader();
                        const file = input.files[0];
                        
                        reader.onload = function(e) {
                            document.getElementById('newImagePreview').src = e.target.result;
                            document.getElementById('fileNameEdit').textContent = file.name;
                            document.getElementById('uploadAreaEdit').classList.add('hidden');
                            document.getElementById('previewAreaEdit').classList.remove('hidden');
                        };
                        reader.readAsDataURL(file);
                    }
                }
                
                function clearEditCarImage() {
                    document.getElementById('gambar').value = '';
                    document.getElementById('uploadAreaEdit').classList.remove('hidden');
                    document.getElementById('previewAreaEdit').classList.add('hidden');
                }
                </script>
            </div>

            <div class="flex justify-end gap-3 pt-6 border-t border-white/10">
                <a href="{{ route('mobil.index') }}" class="px-5 py-2.5 bg-white/10 border border-white/10 rounded-xl text-gray-300 font-medium hover:bg-white/20 transition-colors">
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
