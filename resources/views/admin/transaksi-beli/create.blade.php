@extends('admin.layouts.app')

@section('header', 'Beli Bahan')
@section('subtitle', 'Buat transaksi pembelian bahan yang langsung menambah stok dan mengurangi kas')

@section('content')

<div class="max-w-6xl mx-auto">
    <div class="bg-white rounded-lg shadow-sm p-6">
        <form method="POST" action="{{ route('admin.transaksi-beli.store') }}">
            @csrf
            
            {{-- Info Kas --}}
            <div class="mb-6 p-4 bg-orange-50 border border-orange-200 rounded-lg">
                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <i class="fas fa-wallet text-orange-600 mr-2"></i>
                        <span class="text-orange-800 font-medium">Saldo Kas Saat Ini:</span>
                    </div>
                    <span class="text-xl font-bold text-orange-600">{{ $kas ? $kas->getFormattedSaldo() : 'Rp 0' }}</span>
                </div>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                {{-- Supplier --}}
                <div>
                    <label for="id_supplier" class="block text-sm font-medium text-gray-700 mb-2">Supplier</label>
                    <select id="id_supplier" name="id_supplier" 
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('id_supplier') border-red-500 @enderror" required>
                        <option value="">Pilih Supplier</option>
                        @foreach($suppliers as $supplier)
                            <option value="{{ $supplier->id_supplier }}" {{ old('id_supplier') == $supplier->id_supplier ? 'selected' : '' }}>
                                {{ $supplier->nama_supplier }}
                            </option>
                        @endforeach
                    </select>
                    @error('id_supplier')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Admin --}}
                <div>
                    <label for="id_karyawan" class="block text-sm font-medium text-gray-700 mb-2">Dibeli Oleh (Admin)</label>
                    <select id="id_karyawan" name="id_karyawan" 
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('id_karyawan') border-red-500 @enderror" required>
                        <option value="">Pilih Admin</option>
                        @foreach($karyawans as $karyawan)
                            <option value="{{ $karyawan->id_karyawan }}" {{ old('id_karyawan') == $karyawan->id_karyawan ? 'selected' : '' }}>
                                {{ $karyawan->nama }}
                            </option>
                        @endforeach
                    </select>
                    @error('id_karyawan')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Metode Bayar --}}
                <div>
                    <label for="metode_bayar" class="block text-sm font-medium text-gray-700 mb-2">Metode Bayar</label>
                    <select id="metode_bayar" name="metode_bayar" 
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('metode_bayar') border-red-500 @enderror" required>
                        <option value="">Pilih Metode</option>
                        <option value="Cash" {{ old('metode_bayar') == 'Cash' ? 'selected' : '' }}>Cash</option>
                        <option value="Transfer" {{ old('metode_bayar') == 'Transfer' ? 'selected' : '' }}>Transfer</option>
                        <option value="Hutang" {{ old('metode_bayar') == 'Hutang' ? 'selected' : '' }}>Hutang</option>
                    </select>
                    @error('metode_bayar')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            {{-- Catatan --}}
            <div class="mb-6">
                <label for="catatan" class="block text-sm font-medium text-gray-700 mb-2">Catatan</label>
                <textarea id="catatan" name="catatan" rows="2" 
                          class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                          placeholder="Catatan tambahan...">{{ old('catatan') }}</textarea>
            </div>

            {{-- Items --}}
            <div class="mb-6">
                <div class="flex items-center justify-between mb-4">
                    <label class="block text-sm font-medium text-gray-700">Bahan yang Dibeli</label>
                    <button type="button" id="addItem" class="bg-green-600 hover:bg-green-700 text-white px-3 py-1 rounded text-sm">
                        <i class="fas fa-plus mr-1"></i>Tambah Bahan
                    </button>
                </div>
                
                <div id="itemContainer" class="space-y-3">
                    {{-- Items akan ditambahkan via JavaScript --}}
                </div>
                
                @error('items')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Total --}}
            <div class="mb-6 p-4 bg-gray-50 rounded-lg">
                <div class="flex justify-between items-center">
                    <span class="text-lg font-medium text-gray-700">Total Pembelian:</span>
                    <span id="totalAmount" class="text-xl font-bold text-blue-600">Rp 0</span>
                </div>
                <div id="kasWarning" class="mt-2 text-sm text-red-600 hidden">
                    <i class="fas fa-exclamation-triangle mr-1"></i>
                    Total melebihi saldo kas yang tersedia!
                </div>
            </div>

            {{-- Submit Buttons --}}
            <div class="flex items-center justify-end space-x-3">
                <a href="{{ route('admin.transaksi-beli.index') }}" 
                   class="px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition-colors">
                    Batal
                </a>
                <button type="button" id="submitBtn" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                    <i class="fas fa-shopping-cart mr-2"></i>Beli Bahan
                </button>
            </div>
        </form>
    </div>
</div>

@endsection

@push('scripts')
<script>
let itemIndex = 0;
const bahans = @json($bahans);
const kasSaldo = {{ $kas ? $kas->saldo : 0 }};

// Add supplier filter functionality
document.getElementById('id_supplier').addEventListener('change', function() {
    const supplierId = this.value;
    filterBahansBySupplier(supplierId);
});

function filterBahansBySupplier(supplierId) {
    // Clear existing items when supplier changes
    const container = document.getElementById('itemContainer');
    container.innerHTML = '';
    itemIndex = 0;
    calculateTotal();
    
    // If no supplier selected, don't add any items
    if (!supplierId) {
        return;
    }
    
    // Add one empty row with filtered bahans
    addItemRow('', '', '', supplierId);
}

document.getElementById('addItem').addEventListener('click', function() {
    const supplierId = document.getElementById('id_supplier').value;
    if (!supplierId) {
        alert('Pilih supplier terlebih dahulu!');
        return;
    }
    addItemRow('', '', '', supplierId);
});

function addItemRow(selectedBahan = '', jumlah = '', harga = '', supplierId = '') {
    const container = document.getElementById('itemContainer');
    const row = document.createElement('div');
    row.className = 'grid grid-cols-12 gap-3 p-3 border border-gray-200 rounded-lg items-end';
    
    // Filter bahans by supplier if supplierId is provided
    let filteredBahans = bahans;
    if (supplierId) {
        filteredBahans = bahans.filter(bahan => bahan.supplier.id_supplier == supplierId);
    }
    
    row.innerHTML = `
        <div class="col-span-4">
            <label class="block text-xs font-medium text-gray-700 mb-1">Bahan</label>
            <select name="items[${itemIndex}][id_bahan]" class="w-full px-3 py-2 border border-gray-300 rounded focus:ring-2 focus:ring-blue-500 text-sm" required onchange="updateBahanInfo(this, ${itemIndex})">
                <option value="">Pilih Bahan</option>
                ${filteredBahans.map(bahan => `
                    <option value="${bahan.id_bahan}" data-satuan="${bahan.satuan}" data-harga="${bahan.harga_per_satuan}" data-stok="${bahan.stok}" ${selectedBahan == bahan.id_bahan ? 'selected' : ''}>
                        ${bahan.nama_bahan} (Stok: ${parseFloat(bahan.stok).toLocaleString('id-ID', {minimumFractionDigits: 3, maximumFractionDigits: 3})} ${bahan.satuan})
                    </option>
                `).join('')}
            </select>
        </div>
        <div class="col-span-2">
            <label class="block text-xs font-medium text-gray-700 mb-1">Jumlah Beli</label>
            <input type="number" name="items[${itemIndex}][jumlah_beli]" 
                   value="${jumlah}" step="0.001" min="0.001" 
                   class="w-full px-3 py-2 border border-gray-300 rounded focus:ring-2 focus:ring-blue-500 text-sm" 
                   placeholder="0.000" required onchange="calculateSubTotal(${itemIndex})">
        </div>
        <div class="col-span-2">
            <label class="block text-xs font-medium text-gray-700 mb-1">Harga/Satuan</label>
            <input type="number" name="items[${itemIndex}][harga_satuan]" 
                   value="${harga}" min="0" 
                   class="w-full px-3 py-2 border border-gray-300 rounded focus:ring-2 focus:ring-blue-500 text-sm" 
                   placeholder="0" required onchange="calculateSubTotal(${itemIndex})">
        </div>
        <div class="col-span-2">
            <label class="block text-xs font-medium text-gray-700 mb-1">Sub Total</label>
            <input type="text" id="subtotal_${itemIndex}" readonly 
                   class="w-full px-3 py-2 border border-gray-300 rounded bg-gray-50 text-sm" 
                   placeholder="Rp 0">
        </div>
        <div class="col-span-1">
            <label class="block text-xs font-medium text-gray-700 mb-1">Stok Saat Ini</label>
            <input type="text" id="currentStock_${itemIndex}" readonly 
                   class="w-full px-3 py-2 border border-gray-300 rounded bg-gray-50 text-sm text-xs" 
                   placeholder="-">
        </div>
        <div class="col-span-1">
            <button type="button" onclick="removeItemRow(this)" class="w-full px-3 py-2 text-red-600 hover:text-red-800 border border-red-300 rounded hover:bg-red-50">
                <i class="fas fa-trash"></i>
            </button>
        </div>
    `;
    container.appendChild(row);
    itemIndex++;
}

function removeItemRow(button) {
    button.closest('.grid').remove();
    calculateTotal();
}

function updateBahanInfo(select, index) {
    const selectedOption = select.options[select.selectedIndex];
    if (selectedOption.value) {
        const harga = selectedOption.getAttribute('data-harga');
        const stok = selectedOption.getAttribute('data-stok');
        const satuan = selectedOption.getAttribute('data-satuan');
        
        const hargaInput = select.closest('.grid').querySelector(`input[name="items[${index}][harga_satuan]"]`);
        const stokDisplay = document.getElementById(`currentStock_${index}`);
        
        hargaInput.value = harga;
        stokDisplay.value = parseFloat(stok).toLocaleString('id-ID', {minimumFractionDigits: 3, maximumFractionDigits: 3}) + ' ' + satuan;
        
        calculateSubTotal(index);
    }
}

function calculateSubTotal(index) {
    const row = document.querySelector(`input[name="items[${index}][jumlah_beli]"]`).closest('.grid');
    const jumlah = parseFloat(row.querySelector(`input[name="items[${index}][jumlah_beli]"]`).value) || 0;
    const harga = parseFloat(row.querySelector(`input[name="items[${index}][harga_satuan]"]`).value) || 0;
    const subtotal = jumlah * harga;
    
    document.getElementById(`subtotal_${index}`).value = 'Rp ' + subtotal.toLocaleString('id-ID');
    calculateTotal();
}

function calculateTotal() {
    let total = 0;
    document.querySelectorAll('input[name*="[jumlah_beli]"]').forEach((input, index) => {
        const row = input.closest('.grid');
        const jumlah = parseFloat(input.value) || 0;
        const harga = parseFloat(row.querySelector('input[name*="[harga_satuan]"]').value) || 0;
        total += jumlah * harga;
    });
    
    document.getElementById('totalAmount').textContent = 'Rp ' + total.toLocaleString('id-ID');
    
    // Check kas balance
    const metodeSelect = document.getElementById('metode_bayar');
    const kasWarning = document.getElementById('kasWarning');
    const submitBtn = document.getElementById('submitBtn');
    
    if (metodeSelect.value !== 'Hutang' && total > kasSaldo) {
        kasWarning.classList.remove('hidden');
        submitBtn.disabled = true;
        submitBtn.classList.add('opacity-50', 'cursor-not-allowed');
    } else {
        kasWarning.classList.add('hidden');
        submitBtn.disabled = false;
        submitBtn.classList.remove('opacity-50', 'cursor-not-allowed');
    }
}

// Listen to metode bayar changes
document.getElementById('metode_bayar').addEventListener('change', function() {
    calculateTotal();
});

// Add first row on page load
document.addEventListener('DOMContentLoaded', function() {
    addItemRow();
    
    // Add confirmation for submit button with admin theme
    document.getElementById('submitBtn').addEventListener('click', function(e) {
        e.preventDefault();
        
        const form = this.closest('form');
        let totalItems = 0;
        let totalHarga = 0;
        
        // Check each row for valid data using the correct selectors
        document.querySelectorAll('select[name*="[id_bahan]"]').forEach((bahanSelect, index) => {
            const row = bahanSelect.closest('.grid');
            const jumlahInput = row.querySelector('input[name*="[jumlah_beli]"]');
            const hargaInput = row.querySelector('input[name*="[harga_satuan]"]');
            
            if (bahanSelect && jumlahInput && hargaInput) {
                const bahanId = bahanSelect.value;
                const jumlah = parseFloat(jumlahInput.value) || 0;
                const harga = parseFloat(hargaInput.value) || 0;
                
                // Item valid jika bahan dipilih, jumlah > 0, dan harga > 0
                if (bahanId && bahanId !== '' && jumlah > 0 && harga > 0) {
                    totalItems++;
                    totalHarga += jumlah * harga;
                }
            }
        });
        
        if (totalItems === 0) {
            NotificationCard.warning('Belum ada bahan yang dipilih untuk dibeli.');
            return;
        }
        
        const formattedTotal = new Intl.NumberFormat('id-ID', {
            style: 'currency',
            currency: 'IDR'
        }).format(totalHarga);
        
        NotificationCard.confirmAdmin(
            `Konfirmasi pembelian ${totalItems} jenis bahan dengan total ${formattedTotal}?`,
            function() {
                form.submit();
            },
            {
                title: 'Konfirmasi Pembelian Bahan',
                confirmText: 'Ya, Beli',
                cancelText: 'Batal'
            }
        );
    });
});
</script>
@endpush