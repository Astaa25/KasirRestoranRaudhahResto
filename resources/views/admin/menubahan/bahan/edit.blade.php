@extends('admin.layouts.app')

@section('header', 'Edit Bahan')
@section('subtitle', 'Edit informasi bahan')

@section('content')

<div class="max-w-2xl mx-auto">
    <div class="bg-white rounded-lg shadow-sm p-6">
        <form action="{{ route('admin.menubahan.bahan.update', $bahan->id_bahan) }}" method="POST">
            @csrf
            @method('POST')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                {{-- Supplier --}}
                <div>
                    <label for="id_supplier" class="block text-sm font-medium text-gray-700 mb-2">Supplier</label>
                    <select name="id_supplier" id="id_supplier" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('id_supplier') border-red-500 @enderror" required>
                        <option value="">Pilih Supplier</option>
                        @foreach($suppliers as $supplier)
                            <option value="{{ $supplier->id_supplier }}" {{ ($bahan->id_supplier == $supplier->id_supplier || old('id_supplier') == $supplier->id_supplier) ? 'selected' : '' }}>
                                {{ $supplier->nama_supplier }}
                            </option>
                        @endforeach
                    </select>
                    @error('id_supplier')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Nama Bahan --}}
                <div>
                    <label for="nama_bahan" class="block text-sm font-medium text-gray-700 mb-2">Nama Bahan</label>
                    <input type="text" name="nama_bahan" id="nama_bahan" value="{{ old('nama_bahan', $bahan->nama_bahan) }}" 
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('nama_bahan') border-red-500 @enderror" 
                           placeholder="Contoh: Daging Ayam" required>
                    @error('nama_bahan')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Stok --}}
                <div>
                    <label for="stok" class="block text-sm font-medium text-gray-700 mb-2">Stok</label>
                    <input type="number" name="stok" id="stok" value="{{ old('stok', $bahan->stok) }}" step="0.001" min="0"
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('stok') border-red-500 @enderror" 
                           placeholder="0.000" required>
                    @error('stok')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Stok Minimum --}}
                <div>
                    <label for="stok_minimum" class="block text-sm font-medium text-gray-700 mb-2">Stok Minimum</label>
                    <input type="number" name="stok_minimum" id="stok_minimum" value="{{ old('stok_minimum', $bahan->stok_minimum) }}" step="0.001" min="0"
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('stok_minimum') border-red-500 @enderror" 
                           placeholder="0.000 (0 = peringatan saat habis)" required>
                    <p class="text-xs text-gray-500 mt-1">Set 0 untuk peringatan saat stok habis</p>
                    @error('stok_minimum')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Satuan --}}
                <div>
                    <label for="satuan" class="block text-sm font-medium text-gray-700 mb-2">Satuan</label>
                    <select name="satuan" id="satuan" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('satuan') border-red-500 @enderror" required>
                        <option value="">Pilih Satuan</option>
                        <option value="kg" {{ ($bahan->satuan == 'kg' || old('satuan') == 'kg') ? 'selected' : '' }}>kg (untuk daging, ayam, sayuran besar)</option>
                        <option value="ekor" {{ ($bahan->satuan == 'ekor' || old('satuan') == 'ekor') ? 'selected' : '' }}>ekor (untuk ikan)</option>
                        <option value="ikat" {{ ($bahan->satuan == 'ikat' || old('satuan') == 'ikat') ? 'selected' : '' }}>ikat (untuk sayuran hijau)</option>
                        <option value="liter" {{ ($bahan->satuan == 'liter' || old('satuan') == 'liter') ? 'selected' : '' }}>liter (untuk cairan)</option>
                        <option value="ons" {{ ($bahan->satuan == 'ons' || old('satuan') == 'ons') ? 'selected' : '' }}>ons (untuk bumbu, garam)</option>
                        <option value="pack" {{ ($bahan->satuan == 'pack' || old('satuan') == 'pack') ? 'selected' : '' }}>pack (untuk kemasan)</option>
                    </select>
                    @error('satuan')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Harga per Satuan --}}
                <div>
                    <label for="harga_per_satuan" class="block text-sm font-medium text-gray-700 mb-2">Harga per Satuan</label>
                    <input type="number" name="harga_per_satuan" id="harga_per_satuan" value="{{ old('harga_per_satuan', $bahan->harga_per_satuan) }}" min="0"
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('harga_per_satuan') border-red-500 @enderror" 
                           placeholder="0" required>
                    @error('harga_per_satuan')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            {{-- Submit Buttons --}}
            <div class="flex items-center justify-end space-x-3 mt-6">
                <a href="{{ route('admin.menubahan.bahan.index') }}" 
                   class="px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition-colors">
                    Batal
                </a>
                <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                    <i class="fas fa-save mr-2"></i>Update Bahan
                </button>
            </div>
        </form>
    </div>
</div>

@endsection