@extends('admin.layouts.app')

@section('header', 'Edit Menu')
@section('subtitle', 'Perbarui informasi menu dan bahan yang dibutuhkan')

@section('content')

<div class="max-w-4xl mx-auto">
    <div class="bg-white rounded-lg shadow-sm p-6">
        <form method="POST" action="{{ route('admin.menubahan.menu.update', $menu->id_menu) }}">
            @csrf
            @method('PUT')
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                {{-- Nama Menu --}}
                <div>
                    <label for="nama_menu" class="block text-sm font-medium text-gray-700 mb-2">Nama Menu</label>
                    <input type="text" id="nama_menu" name="nama_menu" value="{{ old('nama_menu', $menu->nama_menu) }}" 
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('nama_menu') border-red-500 @enderror"
                           placeholder="Masukkan nama menu" required>
                    @error('nama_menu')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Kategori --}}
                <div>
                    <label for="id_kategori" class="block text-sm font-medium text-gray-700 mb-2">Kategori</label>
                    <select id="id_kategori" name="id_kategori" 
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('id_kategori') border-red-500 @enderror" required>
                        <option value="">Pilih Kategori</option>
                        @foreach($kategoris as $kategori)
                            <option value="{{ $kategori->id_kategori }}" {{ old('id_kategori', $menu->id_kategori) == $kategori->id_kategori ? 'selected' : '' }}>
                                {{ $kategori->nama_kategori }}
                            </option>
                        @endforeach
                    </select>
                    @error('id_kategori')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Harga --}}
                <div>
                    <label for="harga" class="block text-sm font-medium text-gray-700 mb-2">Harga</label>
                    <div class="relative">
                        <span class="absolute left-3 top-2 text-gray-500">Rp</span>
                        <input type="number" id="harga" name="harga" value="{{ old('harga', $menu->harga) }}" 
                               class="w-full pl-10 pr-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('harga') border-red-500 @enderror"
                               placeholder="0" min="0" required>
                    </div>
                    @error('harga')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            {{-- Bahan-bahan --}}
            <div class="mb-6">
                <div class="flex items-center justify-between mb-4">
                    <label class="block text-sm font-medium text-gray-700">Bahan yang Dibutuhkan</label>
                    <button type="button" id="addBahan" class="bg-green-600 hover:bg-green-700 text-white px-3 py-1 rounded text-sm">
                        <i class="fas fa-plus mr-1"></i>Tambah Bahan
                    </button>
                </div>
                
                <div id="bahanContainer" class="space-y-3">
                    {{-- Existing bahans will be loaded here --}}
                </div>
                
                @error('bahans')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Submit Buttons --}}
            <div class="flex items-center justify-end space-x-3">
                <a href="{{ route('admin.menubahan.menu.index') }}" 
                   class="px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition-colors">
                    Batal
                </a>
                <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                    <i class="fas fa-save mr-2"></i>Perbarui Menu
                </button>
            </div>
        </form>
    </div>
</div>

@endsection

@push('scripts')
<script>
let bahanIndex = 0;
const bahans = @json($bahans);
const existingBahans = @json($menu->bahans);

document.getElementById('addBahan').addEventListener('click', function() {
    addBahanRow();
});

function addBahanRow(selectedBahan = '', jumlah = '') {
    const container = document.getElementById('bahanContainer');
    const row = document.createElement('div');
    row.className = 'flex items-center space-x-3 p-3 border border-gray-200 rounded-lg';
    row.innerHTML = `
        <div class="flex-1">
            <select name="bahans[${bahanIndex}][id_bahan]" class="w-full px-3 py-2 border border-gray-300 rounded focus:ring-2 focus:ring-blue-500" required>
                <option value="">Pilih Bahan</option>
                ${bahans.map(bahan => `
                    <option value="${bahan.id_bahan}" ${selectedBahan == bahan.id_bahan ? 'selected' : ''}>
                        ${bahan.nama_bahan} (Stok: ${parseFloat(bahan.stok).toLocaleString('id-ID', {minimumFractionDigits: 3, maximumFractionDigits: 3})} ${bahan.satuan})
                    </option>
                `).join('')}
            </select>
        </div>
        <div class="w-32">
            <input type="number" name="bahans[${bahanIndex}][jumlah_dibutuhkan]" 
                   value="${jumlah}" step="0.001" min="0.001" 
                   class="w-full px-3 py-2 border border-gray-300 rounded focus:ring-2 focus:ring-blue-500" 
                   placeholder="Jumlah" required>
        </div>
        <button type="button" onclick="removeBahanRow(this)" class="text-red-600 hover:text-red-800">
            <i class="fas fa-trash"></i>
        </button>
    `;
    container.appendChild(row);
    bahanIndex++;
}

function removeBahanRow(button) {
    button.closest('.flex').remove();
}

// Load existing bahans on page load
document.addEventListener('DOMContentLoaded', function() {
    existingBahans.forEach(bahan => {
        addBahanRow(bahan.id_bahan, bahan.pivot.jumlah_dibutuhkan);
    });
    
    // Add empty row if no existing bahans
    if (existingBahans.length === 0) {
        addBahanRow();
    }
});
</script>
@endpush