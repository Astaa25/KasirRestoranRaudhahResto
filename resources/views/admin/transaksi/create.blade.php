@extends('admin.layouts.app')

@section('header', 'Tambah Transaksi')
@section('subtitle', 'Buat transaksi penjualan baru')

@section('content')

<div class="bg-white rounded-lg shadow-sm p-6">
    <form id="transaksi-form" method="POST" action="{{ route('admin.transaksi.store') }}">
        @csrf
        
        {{-- Karyawan Selection --}}
        <div class="mb-6">
            <label for="id_karyawan" class="block text-sm font-medium text-gray-700 mb-2">
                <i class="fas fa-user text-orange-600 mr-2"></i>
                Karyawan
            </label>
            <select name="id_karyawan" id="id_karyawan" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-orange-500" required>
                <option value="">Pilih Karyawan</option>
                @foreach($karyawans as $karyawan)
                    <option value="{{ $karyawan->id_karyawan }}" {{ old('id_karyawan') == $karyawan->id_karyawan ? 'selected' : '' }}>
                        {{ $karyawan->nama }} ({{ $karyawan->role }})
                    </option>
                @endforeach
            </select>
            @error('id_karyawan')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        {{-- Payment Method --}}
        <div class="mb-6">
            <label for="metode_bayar" class="block text-sm font-medium text-gray-700 mb-2">
                <i class="fas fa-credit-card text-orange-600 mr-2"></i>
                Metode Pembayaran
            </label>
            <select name="metode_bayar" id="metode_bayar" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-orange-500" required>
                <option value="Cash" {{ old('metode_bayar') == 'Cash' ? 'selected' : '' }}>Cash</option>
                <option value="Transfer" {{ old('metode_bayar') == 'Transfer' ? 'selected' : '' }}>Transfer</option>
                <option value="QRIS" {{ old('metode_bayar') == 'QRIS' ? 'selected' : '' }}>QRIS</option>
            </select>
            @error('metode_bayar')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        {{-- Menu Selection --}}
        <div class="mb-6">
            <label class="block text-sm font-medium text-gray-700 mb-4">
                <i class="fas fa-hamburger text-orange-600 mr-2"></i>
                Pilih Menu
            </label>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 max-h-96 overflow-y-auto border border-gray-200 rounded-lg p-4">
                @foreach($menus as $menu)
                    @php
                        $status = $menu->getStatus();
                        $isAvailable = $status !== 'tidak_tersedia';
                    @endphp
                    <div class="menu-item border border-gray-200 rounded-lg p-3 {{ !$isAvailable ? 'opacity-50' : 'hover:border-orange-300' }}" 
                         data-menu-id="{{ $menu->id_menu }}"
                         data-menu-nama="{{ $menu->nama_menu }}"
                         data-menu-harga="{{ $menu->harga }}"
                         data-available="{{ $isAvailable ? 'true' : 'false' }}">
                        
                        <div class="flex items-center justify-between mb-2">
                            <h4 class="font-medium text-gray-800">{{ $menu->nama_menu }}</h4>
                            <span class="text-sm px-2 py-1 rounded-full {{ $menu->getStatusColor() }}">
                                {{ $menu->getStatusText() }}
                            </span>
                        </div>
                        
                        <p class="text-sm text-gray-600 mb-2">{{ $menu->kategori->nama_kategori }}</p>
                        <p class="text-lg font-bold text-orange-600 mb-3">Rp {{ number_format($menu->harga, 0, ',', '.') }}</p>
                        
                        <div class="flex items-center space-x-2">
                            <button type="button" class="quantity-btn minus-btn w-8 h-8 bg-gray-200 rounded-full text-sm hover:bg-gray-300 {{ !$isAvailable ? 'cursor-not-allowed' : '' }}" 
                                    {{ !$isAvailable ? 'disabled' : '' }}>-</button>
                            <input type="number" class="quantity-input w-16 text-center border border-gray-300 rounded px-2 py-1" 
                                   value="0" min="0" max="99" {{ !$isAvailable ? 'disabled' : '' }}>
                            <button type="button" class="quantity-btn plus-btn w-8 h-8 bg-orange-600 text-white rounded-full text-sm hover:bg-orange-700 {{ !$isAvailable ? 'cursor-not-allowed' : '' }}" 
                                    {{ !$isAvailable ? 'disabled' : '' }}>+</button>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- Order Summary --}}
        <div class="mb-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">
                <i class="fas fa-receipt text-orange-600 mr-2"></i>
                Ringkasan Pesanan
            </h3>
            
            <div id="order-summary" class="bg-gray-50 rounded-lg p-4 min-h-24">
                <p class="text-gray-500 text-center py-4" id="empty-order">Belum ada menu yang dipilih</p>
            </div>
            
            <div class="mt-4 flex justify-between items-center text-lg font-bold">
                <span>Total:</span>
                <span id="total-amount" class="text-orange-600">Rp 0</span>
            </div>
        </div>

        {{-- Action Buttons --}}
        <div class="flex space-x-4">
            <button type="submit" class="flex-1 bg-orange-600 text-white py-3 px-6 rounded-lg hover:bg-orange-700 transition-colors font-medium disabled:bg-gray-300 disabled:cursor-not-allowed" 
                    id="submit-btn" disabled>
                <i class="fas fa-save mr-2"></i>
                Simpan Transaksi
            </button>
            <a href="{{ route('admin.transaksi.index') }}" class="flex-1 bg-gray-200 text-gray-700 py-3 px-6 rounded-lg hover:bg-gray-300 transition-colors font-medium text-center">
                <i class="fas fa-times mr-2"></i>
                Batal
            </a>
        </div>
    </form>
</div>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const orderItems = [];
    
    // Handle quantity buttons
    document.querySelectorAll('.menu-item').forEach(item => {
        const menuId = item.dataset.menuId;
        const menuNama = item.dataset.menuNama;
        const menuHarga = parseInt(item.dataset.menuHarga);
        const isAvailable = item.dataset.available === 'true';
        
        if (!isAvailable) return;
        
        const quantityInput = item.querySelector('.quantity-input');
        const minusBtn = item.querySelector('.minus-btn');
        const plusBtn = item.querySelector('.plus-btn');
        
        plusBtn.addEventListener('click', function() {
            const currentValue = parseInt(quantityInput.value);
            quantityInput.value = currentValue + 1;
            updateOrderSummary();
        });
        
        minusBtn.addEventListener('click', function() {
            const currentValue = parseInt(quantityInput.value);
            if (currentValue > 0) {
                quantityInput.value = currentValue - 1;
                updateOrderSummary();
            }
        });
        
        quantityInput.addEventListener('change', function() {
            const value = parseInt(this.value) || 0;
            this.value = Math.max(0, Math.min(99, value));
            updateOrderSummary();
        });
    });
    
    function updateOrderSummary() {
        const orderSummary = document.getElementById('order-summary');
        const emptyOrder = document.getElementById('empty-order');
        const totalAmount = document.getElementById('total-amount');
        const submitBtn = document.getElementById('submit-btn');
        
        // Clear current order items
        orderItems.length = 0;
        let total = 0;
        
        // Collect all selected items
        document.querySelectorAll('.menu-item').forEach(item => {
            const quantityInput = item.querySelector('.quantity-input');
            const quantity = parseInt(quantityInput.value) || 0;
            
            if (quantity > 0) {
                const menuId = item.dataset.menuId;
                const menuNama = item.dataset.menuNama;
                const menuHarga = parseInt(item.dataset.menuHarga);
                const subtotal = menuHarga * quantity;
                
                orderItems.push({
                    id_menu: menuId,
                    nama: menuNama,
                    harga: menuHarga,
                    jumlah: quantity,
                    subtotal: subtotal
                });
                
                total += subtotal;
            }
        });
        
        // Update display
        if (orderItems.length === 0) {
            emptyOrder.style.display = 'block';
            orderSummary.innerHTML = '<p class="text-gray-500 text-center py-4" id="empty-order">Belum ada menu yang dipilih</p>';
            submitBtn.disabled = true;
        } else {
            emptyOrder.style.display = 'none';
            
            let summaryHtml = '';
            orderItems.forEach(item => {
                summaryHtml += `
                    <div class="flex justify-between items-center py-2 border-b border-gray-200 last:border-b-0">
                        <div>
                            <span class="font-medium">${item.nama}</span>
                            <span class="text-sm text-gray-500 ml-2">${item.jumlah}x</span>
                        </div>
                        <span class="font-medium">Rp ${item.subtotal.toLocaleString('id-ID')}</span>
                    </div>
                `;
            });
            
            orderSummary.innerHTML = summaryHtml;
            submitBtn.disabled = false;
        }
        
        totalAmount.textContent = `Rp ${total.toLocaleString('id-ID')}`;
    }
    
    // Handle form submission
    document.getElementById('transaksi-form').addEventListener('submit', function(e) {
        e.preventDefault();
        
        if (orderItems.length === 0) {
            NotificationCard.warning('Pilih minimal satu menu untuk transaksi');
            return;
        }
        
        // Add order items to form data
        const formData = new FormData(this);
        orderItems.forEach((item, index) => {
            formData.append(`items[${index}][id_menu]`, item.id_menu);
            formData.append(`items[${index}][jumlah]`, item.jumlah);
        });
        
        // Show loading state
        const submitBtn = document.getElementById('submit-btn');
        const originalText = submitBtn.innerHTML;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Menyimpan...';
        submitBtn.disabled = true;
        
        // Submit form
        fetch(this.action, {
            method: 'POST',
            body: formData,
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                NotificationCard.success('Transaksi berhasil disimpan!', {
                    onConfirm: function() {
                        window.location.href = '{{ route("admin.transaksi.index") }}';
                    }
                });
            } else {
                NotificationCard.error(data.message || 'Terjadi kesalahan saat menyimpan transaksi');
                
                // Restore button state
                submitBtn.innerHTML = originalText;
                submitBtn.disabled = false;
            }
        })
        .catch(error => {
            console.error('Error:', error);
            NotificationCard.error('Terjadi kesalahan sistem');
            
            // Restore button state
            submitBtn.innerHTML = originalText;
            submitBtn.disabled = false;
        });
    });
});
</script>
@endpush