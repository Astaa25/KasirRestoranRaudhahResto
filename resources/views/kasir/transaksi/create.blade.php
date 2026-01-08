@extends('kasir.layouts.app')

@section('header', 'Kasir - Meja ' . $nomorMeja)
@section('subtitle', 'Pilih menu untuk meja nomor ' . $nomorMeja)

@section('content')

<div class="flex h-full">
    {{-- LEFT SIDE - Menu Cards --}}
    <div class="flex-1 bg-transparent pl-2 pt-4 pr-8 pb-8">
        {{-- Kategori Tabs --}}
        <div class="mb-6">
            <div class="flex space-x-2 overflow-x-auto scrollbar-hide">
                <button class="kategori-tab active px-4 py-2 bg-orange-600 text-white rounded-lg whitespace-nowrap transition-colors" 
                        data-kategori="all">
                    Semua Menu
                </button>
                @foreach($kategoris as $kategori)
                    <button class="kategori-tab px-4 py-2 bg-white text-gray-700 rounded-lg hover:bg-orange-50 whitespace-nowrap transition-colors" 
                            data-kategori="{{ $kategori->id_kategori }}">
                        {{ $kategori->nama_kategori }}
                    </button>
                @endforeach
            </div>
        </div>
        
        {{-- Menu Cards --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4 overflow-y-auto scrollbar-hide rounded-lg" style="max-height: calc(100vh - 180px);">
            {{-- Tampilkan semua menu terurut A-Z --}}
            @foreach($allMenus as $menu)
                @php
                    $status = $menu->getStatus();
                    $isAvailable = $status !== 'tidak_tersedia';
                @endphp
                <div class="menu-card bg-white rounded-lg shadow-sm hover:shadow-md transition-all duration-300 cursor-pointer border-2 border-transparent hover:border-orange-200 relative {{ !$isAvailable ? 'opacity-60' : '' }}" 
                     data-kategori="{{ $menu->id_kategori }}"
                     data-menu-id="{{ $menu->id_menu }}"
                     data-menu-nama="{{ $menu->nama_menu }}"
                     data-menu-harga="{{ $menu->harga }}"
                     data-available="{{ $isAvailable ? 'true' : 'false' }}">
                    
                    {{-- Menu Image Placeholder --}}
                    <div class="h-32 bg-orange-200 rounded-t-lg flex items-center justify-center relative">
                        <i class="fas fa-utensils text-orange-600 text-3xl"></i>
                        
                        {{-- Status Badge --}}
                        <div class="absolute bottom-2 left-2">
                            @php
                                $status = $menu->getStatus();
                                $statusText = $menu->getStatusText();
                                $statusColor = $menu->getStatusColor();
                            @endphp
                            <span class="status-badge px-2 py-1 text-xs font-medium rounded-full {{ $statusColor }}">
                                {{ $statusText }}
                            </span>
                        </div>
                    </div>
                    
                    {{-- Menu Info --}}
                    <div class="p-4">
                        <h3 class="font-semibold text-gray-800 mb-1 truncate">{{ $menu->nama_menu }}</h3>
                        <p class="text-sm text-gray-500 mb-3">{{ $menu->kategori->nama_kategori }}</p>
                        
                        {{-- Price and Add Button --}}
                        <div class="flex items-center justify-between">
                            <div>
                                <span class="text-lg font-bold text-orange-600">
                                    Rp {{ number_format($menu->harga, 0, ',', '.') }}
                                </span>
                                <p class="text-xs text-gray-400">per porsi</p>
                            </div>
                            <button class="add-menu-btn w-10 h-10 {{ $isAvailable ? 'bg-orange-600 text-white hover:bg-orange-700' : 'bg-gray-300 text-gray-500 cursor-not-allowed' }} rounded-full transition-colors flex items-center justify-center shadow-lg hover:shadow-xl" 
                                    {{ !$isAvailable ? 'disabled' : '' }}>
                                <i class="fas fa-plus"></i>
                            </button>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
    
    {{-- RIGHT SIDE - Order Panel --}}
    <div class="w-96 bg-white border-l border-gray-200 flex flex-col rounded-r-2xl rounded-l-2xl shadow-lg">
        {{-- Header --}}
        <div class="p-8 border-b border-gray-200 rounded-tr-2xl">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-xl font-bold text-gray-800">Pesanan</h2>
                <span class="px-3 py-1 bg-orange-100 text-orange-800 rounded-full text-sm font-medium">
                    Meja {{ $nomorMeja }}
                </span>
            </div>
            
            {{-- Quick Actions --}}
            <div class="grid grid-cols-2 gap-2">
                <button id="save-order-btn" class="flex items-center justify-center px-3 py-2 bg-blue-100 text-blue-700 rounded-lg hover:bg-blue-200 transition-colors text-sm">
                    <i class="fas fa-save mr-1"></i>
                    Simpan
                </button>
                <button id="clear-btn" class="flex items-center justify-center px-3 py-2 bg-red-100 text-red-700 rounded-lg hover:bg-red-200 transition-colors text-sm">
                    <i class="fas fa-trash mr-1"></i>
                    Clear
                </button>
            </div>
        </div>
        
        {{-- Order Items --}}
        <div class="flex-1 p-8 overflow-y-auto scrollbar-hide">
            <div id="order-items" class="space-y-3">
                <div class="text-center text-gray-500 py-8" id="empty-order">
                    <i class="fas fa-shopping-cart text-4xl mb-4 text-gray-300"></i>
                    <p>Belum ada pesanan</p>
                    <p class="text-sm">Pilih menu dari sebelah kiri</p>
                </div>
            </div>
        </div>
        
        {{-- Order Summary --}}
        <div class="p-8 border-t border-gray-200 bg-white rounded-br-2xl rounded-bl-2xl">
            <div class="space-y-2 mb-4">
                <div class="flex justify-between font-bold text-lg border-t pt-2">
                    <span>Total:</span>
                    <span id="total">Rp 0</span>
                </div>
            </div>
            
            {{-- Payment Method --}}
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-2">Metode Pembayaran</label>
                <select id="metode-bayar" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-orange-500">
                    <option value="Cash">Cash</option>
                    <option value="Transfer">Transfer</option>
                </select>
            </div>
            
            {{-- Action Buttons --}}
            <div class="space-y-2">
                <button id="bayar-btn" class="w-full bg-orange-600 text-white py-3 rounded-lg hover:bg-orange-700 transition-colors font-medium disabled:bg-gray-300 disabled:cursor-not-allowed" disabled>
                    <i class="fas fa-credit-card mr-2"></i>
                    Bayar Sekarang
                </button>
                <button id="print-bill-btn" class="w-full bg-gray-200 text-gray-700 py-2 rounded-lg hover:bg-gray-300 transition-colors">
                    <i class="fas fa-print mr-2"></i>
                    Print Bill
                </button>
            </div>
        </div>
    </div>
</div>

{{-- Custom Styles --}}
<style>
    /* Fix menu card hover effects */
    .menu-card {
        transition: all 0.3s ease;
        transform: translateY(0);
        border-radius: 0.5rem; /* lg rounded */
    }
    
    .menu-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        border-color: #fed7aa;
    }
    
    .scrollbar-hide {
        -ms-overflow-style: none;
        scrollbar-width: none;
    }
    .scrollbar-hide::-webkit-scrollbar {
        display: none;
    }
    
    .kategori-tab.active {
        background-color: #ea580c !important;
        color: white !important;
    }
    
    .kategori-tab:not(.active) {
        background-color: white;
        color: #374151;
    }
    
    .kategori-tab:not(.active):hover {
        background-color: #fed7aa;
    }
</style>

@endsection

@push('scripts')
<script>
// Global variables
let orderItems = [];
let nomorMeja = "{{ $nomorMeja }}";
let isProcessing = false; // Prevent multiple clicks

// Initialize when page loads
document.addEventListener('DOMContentLoaded', function() {
    console.log('Page loaded for meja:', nomorMeja);
    
    setupKategoriTabs();
    setupMenuButtons();
    setupActionButtons();
    
    // Load existing order if any
    @if(isset($orderItems) && count($orderItems) > 0)
        orderItems = @json($orderItems);
        updateOrderDisplay();
    @endif
    
    // Initialize menu statuses on page load
    refreshMenuStatuses();
});

function setupKategoriTabs() {
    document.querySelectorAll('.kategori-tab').forEach(tab => {
        tab.addEventListener('click', function() {
            const kategoriId = this.dataset.kategori;
            
            // Update active tab - remove active from all, add to clicked
            document.querySelectorAll('.kategori-tab').forEach(t => {
                t.classList.remove('active');
                t.classList.remove('bg-orange-600', 'text-white');
                t.classList.add('bg-white', 'text-gray-700', 'hover:bg-orange-50');
            });
            
            // Add active to clicked tab
            this.classList.add('active');
            this.classList.remove('bg-white', 'text-gray-700', 'hover:bg-orange-50');
            this.classList.add('bg-orange-600', 'text-white');
            
            // Show/hide menu cards efficiently
            const menuCards = document.querySelectorAll('.menu-card');
            menuCards.forEach(card => {
                const shouldShow = kategoriId === 'all' || card.dataset.kategori === kategoriId;
                card.style.display = shouldShow ? 'block' : 'none';
            });
        });
    });
}

function setupMenuButtons() {
    // Use event delegation to avoid multiple listeners
    const menuContainer = document.querySelector('.grid');
    if (!menuContainer) return;
    
    menuContainer.addEventListener('click', function(e) {
        // Find the add button
        const addBtn = e.target.closest('.add-menu-btn');
        if (!addBtn || addBtn.disabled || isProcessing) return;
        
        e.preventDefault();
        e.stopPropagation();
        
        const card = addBtn.closest('.menu-card');
        if (!card) return;
        
        const menuId = card.dataset.menuId;
        const menuNama = card.dataset.menuNama;
        const menuHarga = parseInt(card.dataset.menuHarga);
        
        if (menuId && menuNama && menuHarga) {
            addToOrder(menuId, menuNama, menuHarga);
        }
    });
}

function setupActionButtons() {
    const saveBtn = document.getElementById('save-order-btn');
    const clearBtn = document.getElementById('clear-btn');
    const bayarBtn = document.getElementById('bayar-btn');
    const printBtn = document.getElementById('print-bill-btn');
    
    if (saveBtn) saveBtn.addEventListener('click', saveOrder);
    if (clearBtn) clearBtn.addEventListener('click', clearOrder);
    if (bayarBtn) bayarBtn.addEventListener('click', processPayment);
    if (printBtn) printBtn.addEventListener('click', printBill);
}

function addToOrder(menuId, menuNama, menuHarga) {
    if (isProcessing) return;
    
    console.log('Adding to order:', {menuId, menuNama, menuHarga});
    
    // Call real-time API to add to cart and reduce stock
    isProcessing = true;
    
    // Show loading state on the button
    const menuCard = document.querySelector(`[data-menu-id="${menuId}"]`);
    const addBtn = menuCard?.querySelector('.add-menu-btn');
    const originalBtnContent = addBtn?.innerHTML;
    
    if (addBtn) {
        addBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
        addBtn.disabled = true;
    }
    
    fetch('/kasir/transaksi/add-to-cart', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({
            id_menu: menuId,
            quantity: 1,
            nomor_meja: nomorMeja
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Update local order items
            const existingIndex = orderItems.findIndex(item => item.id_menu == menuId);
            
            if (existingIndex >= 0) {
                orderItems[existingIndex].jumlah += 1;
            } else {
                orderItems.push({
                    id_menu: menuId,
                    nama: menuNama,
                    harga: menuHarga,
                    jumlah: 1
                });
            }
            
            // Update UI
            updateOrderDisplay();
            
            // Update menu status in real-time
            if (data.menu_status) {
                updateMenuStatus(data.menu_status);
            }
            
            // Removed success notification for adding menu
        } else {
            showAlert('Error: ' + data.message, 'error');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showAlert('Terjadi kesalahan sistem', 'error');
    })
    .finally(() => {
        // Restore button state
        if (addBtn && originalBtnContent) {
            addBtn.innerHTML = originalBtnContent;
            // Only enable if menu is still available
            const isAvailable = menuCard?.getAttribute('data-available') === 'true';
            addBtn.disabled = !isAvailable;
        }
        isProcessing = false;
    });
}

function updateOrderDisplay() {
    hasUnsavedOrder = orderItems.length > 0; // Track unsaved order
    
    const container = document.getElementById('order-items');
    const emptyDiv = document.getElementById('empty-order');
    const totalElement = document.getElementById('total');
    const bayarBtn = document.getElementById('bayar-btn');
    const saveBtn = document.getElementById('save-order-btn');
    
    if (orderItems.length === 0) {
        emptyDiv.style.display = 'block';
        bayarBtn.disabled = true;
        saveBtn.disabled = true;
        totalElement.textContent = 'Rp 0';
        
        // Clear existing items
        const existingItems = container.querySelectorAll('.order-item');
        existingItems.forEach(item => item.remove());
        return;
    }
    
    emptyDiv.style.display = 'none';
    bayarBtn.disabled = false;
    saveBtn.disabled = false;
    
    // Use DocumentFragment for better performance
    const fragment = document.createDocumentFragment();
    let total = 0;
    
    // Clear existing items first
    const existingItems = container.querySelectorAll('.order-item');
    existingItems.forEach(item => item.remove());
    
    orderItems.forEach((item) => {
        const subtotal = item.harga * item.jumlah;
        total += subtotal;
        
        const itemDiv = document.createElement('div');
        itemDiv.className = 'order-item flex items-center justify-between p-3 bg-white rounded-lg border mb-2';
        itemDiv.innerHTML = `
            <div class="flex-1">
                <h4 class="font-medium">${item.nama}</h4>
                <p class="text-sm text-gray-500">Rp ${item.harga.toLocaleString('id-ID')}</p>
            </div>
            <div class="flex items-center space-x-2">
                <button onclick="updateQuantity('${item.id_menu}', ${item.jumlah - 1})" 
                        class="w-6 h-6 bg-gray-200 rounded-full text-xs hover:bg-gray-300 transition-colors">-</button>
                <span class="w-8 text-center font-medium">${item.jumlah}</span>
                <button onclick="updateQuantity('${item.id_menu}', ${item.jumlah + 1})" 
                        class="w-6 h-6 bg-orange-600 text-white rounded-full text-xs hover:bg-orange-700 transition-colors">+</button>
            </div>
            <div class="ml-4 text-right">
                <p class="font-medium">Rp ${subtotal.toLocaleString('id-ID')}</p>
                <button onclick="removeFromOrder('${item.id_menu}')" 
                        class="text-red-500 text-sm hover:text-red-700 transition-colors">Hapus</button>
            </div>
        `;
        
        fragment.appendChild(itemDiv);
    });
    
    container.appendChild(fragment);
    totalElement.textContent = `Rp ${total.toLocaleString('id-ID')}`;
}

function updateQuantity(menuId, newQuantity) {
    if (isProcessing) return;
    
    const item = orderItems.find(item => item.id_menu == menuId);
    if (!item) return;
    
    const currentQuantity = item.jumlah;
    const difference = newQuantity - currentQuantity;
    
    if (newQuantity <= 0) {
        removeFromOrder(menuId);
        return;
    }
    
    if (difference === 0) return; // No change
    
    isProcessing = true;
    
    // Determine API call based on difference
    const apiUrl = difference > 0 ? '/kasir/transaksi/add-to-cart' : '/kasir/transaksi/remove-from-cart';
    const quantity = Math.abs(difference);
    
    fetch(apiUrl, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({
            id_menu: menuId,
            quantity: quantity,
            nomor_meja: nomorMeja
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Update local order items
            item.jumlah = newQuantity;
            updateOrderDisplay();
            
            // Update menu status in real-time
            if (data.menu_status) {
                updateMenuStatus(data.menu_status);
            }
            
            // Only show notification when reducing quantity (not when removing completely)
            if (difference < 0 && newQuantity > 0) {
                showAlert('Menu berhasil dikurangi', 'success');
            }
        } else {
            showAlert('Error: ' + data.message, 'error');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showAlert('Terjadi kesalahan sistem', 'error');
    })
    .finally(() => {
        isProcessing = false;
    });
}

function removeFromOrder(menuId) {
    if (isProcessing) return;
    
    const item = orderItems.find(item => item.id_menu == menuId);
    if (!item) return;
    
    isProcessing = true;
    
    fetch('/kasir/transaksi/remove-from-cart', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({
            id_menu: menuId,
            quantity: item.jumlah, // Remove all quantity
            nomor_meja: nomorMeja
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Update local order items
            orderItems = orderItems.filter(item => item.id_menu != menuId);
            updateOrderDisplay();
            
            // Update menu status in real-time
            if (data.menu_status) {
                updateMenuStatus(data.menu_status);
            }
            
            // No notification when removing menu
        } else {
            showAlert('Error: ' + data.message, 'error');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showAlert('Terjadi kesalahan sistem', 'error');
    })
    .finally(() => {
        isProcessing = false;
    });
}

function clearOrder() {
    if (isProcessing || orderItems.length === 0) {
        if (orderItems.length === 0) {
            showAlert('Tidak ada pesanan untuk dihapus', 'warning');
        }
        return;
    }
    
    // Show confirmation dialog using notification card
    NotificationCard.confirmDelete(
        'Apakah Anda yakin ingin menghapus semua pesanan? Stok akan dikembalikan.',
        function() {
            isProcessing = true;
            
            // Remove all items one by one to restore stock properly
            const promises = orderItems.map(item => {
                return fetch('/kasir/transaksi/remove-from-cart', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify({
                        id_menu: item.id_menu,
                        quantity: item.jumlah,
                        nomor_meja: nomorMeja
                    })
                }).then(response => response.json());
            });
            
            Promise.all(promises)
            .then(results => {
                // Check if all operations succeeded
                const allSuccess = results.every(result => result.success);
                
                if (allSuccess) {
                    orderItems = [];
                    updateOrderDisplay();
                    
                    // Refresh all menu statuses
                    refreshMenuStatuses();
                    
                    showAlert('Pesanan berhasil dihapus dan stok dikembalikan', 'success');
                } else {
                    showAlert('Beberapa item gagal dihapus', 'error');
                }
            })
            .catch(error => {
                console.error('Error clearing order:', error);
                showAlert('Terjadi kesalahan saat menghapus pesanan', 'error');
            })
            .finally(() => {
                isProcessing = false;
            });
        },
        {
            title: 'Konfirmasi Hapus Pesanan',
            confirmText: 'Ya, Hapus',
            cancelText: 'Batal'
        }
    );
}

function saveOrder() {
    if (isProcessing || orderItems.length === 0) {
        if (orderItems.length === 0) {
            showAlert('Belum ada pesanan untuk disimpan!', 'warning');
        }
        return;
    }
    
    // Calculate total for confirmation
    const total = orderItems.reduce((sum, item) => sum + (item.harga * item.jumlah), 0);
    const formattedTotal = new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR'
    }).format(total);
    
    // Show confirmation dialog
    NotificationCard.confirmKasir(
        `Simpan pesanan dengan total ${formattedTotal}?`,
        function() {
            sendRequest('save_order');
        },
        {
            title: 'Konfirmasi Simpan Pesanan',
            confirmText: 'Ya, Simpan',
            cancelText: 'Batal'
        }
    );
}

function processPayment() {
    if (isProcessing || orderItems.length === 0) {
        if (orderItems.length === 0) {
            showAlert('Belum ada pesanan!', 'warning');
        }
        return;
    }
    
    // Calculate total for confirmation
    const total = orderItems.reduce((sum, item) => sum + (item.harga * item.jumlah), 0);
    const formattedTotal = new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR'
    }).format(total);
    
    // Show confirmation dialog with total amount
    NotificationCard.confirmKasir(
        `Proses pembayaran untuk total ${formattedTotal}?`,
        function() {
            sendRequest('process_payment');
        },
        {
            title: 'Konfirmasi Pembayaran',
            confirmText: 'Ya, Bayar',
            cancelText: 'Batal'
        }
    );
}

function printBill() {
    if (orderItems.length === 0) {
        showAlert('Belum ada pesanan untuk dicetak!', 'warning');
        return;
    }
    
    // Create better formatted print content
    let printContent = `
        <html>
        <head>
            <title>Bill Preview - Meja ${nomorMeja}</title>
            <style>
                body {
                    font-family: 'Courier New', monospace;
                    font-size: 11px;
                    line-height: 1.3;
                    width: 300px;
                    margin: 0 auto;
                    padding: 10px;
                }
                .header {
                    text-align: center;
                    margin-bottom: 15px;
                    border-bottom: 1px dashed #333;
                    padding-bottom: 10px;
                }
                .header h1 {
                    font-size: 16px;
                    font-weight: bold;
                    margin-bottom: 3px;
                    letter-spacing: 2px;
                }
                .info-row {
                    display: flex;
                    justify-content: space-between;
                    margin-bottom: 2px;
                    font-size: 10px;
                }
                .item {
                    margin-bottom: 6px;
                    padding-bottom: 4px;
                }
                .item-name {
                    font-weight: bold;
                    font-size: 11px;
                    margin-bottom: 1px;
                }
                .item-detail {
                    display: flex;
                    justify-content: space-between;
                    font-size: 10px;
                }
                .total-section {
                    border-top: 1px dashed #333;
                    padding-top: 10px;
                    margin-top: 15px;
                }
                .total-final {
                    font-weight: bold;
                    font-size: 12px;
                    border-top: 1px solid #333;
                    padding-top: 5px;
                    margin-top: 5px;
                    display: flex;
                    justify-content: space-between;
                }
                .footer {
                    text-align: center;
                    margin-top: 15px;
                    border-top: 1px dashed #333;
                    padding-top: 10px;
                    font-size: 9px;
                }
            </style>
        </head>
        <body>
            <div class="header">
                <h1>RAUDHAH RESTO</h1>
                <div style="font-size: 9px; margin-bottom: 5px; font-style: italic;">Cita Rasa Nusantara Terbaik</div>
                <div style="font-size: 9px; line-height: 1.2;">
                    Jl. Contoh No. 123, Jakarta<br>
                    Telepon: +62 812 7994 8618<br>
                    WhatsApp: +62 812 7994 8618
                </div>
            </div>
            
            <div style="margin-bottom: 15px; border-bottom: 1px dashed #333; padding-bottom: 10px;">
                <div class="info-row">
                    <span>Meja:</span>
                    <span><strong>${nomorMeja}</strong></span>
                </div>
                <div class="info-row">
                    <span>Tanggal:</span>
                    <span><strong>${new Date().toLocaleDateString('id-ID')}</strong></span>
                </div>
                <div class="info-row">
                    <span>Waktu:</span>
                    <span><strong>${new Date().toLocaleTimeString('id-ID')}</strong></span>
                </div>
            </div>
            
            <div style="margin-bottom: 15px;">
                <div style="text-align: center; font-weight: bold; margin-bottom: 8px; font-size: 11px; border-bottom: 1px solid #333; padding-bottom: 3px;">DETAIL PESANAN</div>`;
    
    let total = 0;
    orderItems.forEach((item, index) => {
        const subtotal = item.harga * item.jumlah;
        total += subtotal;
        
        printContent += `
                <div class="item">
                    <div class="item-name">${item.nama}</div>
                    <div class="item-detail">
                        <span>${item.jumlah} x Rp ${item.harga.toLocaleString('id-ID')}</span>
                        <span><strong>Rp ${subtotal.toLocaleString('id-ID')}</strong></span>
                    </div>
                </div>`;
        
        if (index < orderItems.length - 1) {
            printContent += `<div style="text-align: center; margin: 8px 0; font-size: 10px;">- - - - - - - - - - - - - - - -</div>`;
        }
    });
    
    printContent += `
            </div>
            
            <div style="text-align: center; margin: 10px 0; padding: 5px; border: 1px solid #333; font-size: 10px;">
                <div>Metode Pembayaran:</div>
                <div style="font-weight: bold; font-size: 11px;">Cash</div>
            </div>
            
            <div class="total-section">
                <div style="display: flex; justify-content: space-between; margin-bottom: 3px; font-size: 10px;">
                    <span>Subtotal</span>
                    <span>Rp ${total.toLocaleString('id-ID')}</span>
                </div>
                <div style="display: flex; justify-content: space-between; margin-bottom: 3px; font-size: 10px;">
                    <span>Pajak (0%)</span>
                    <span>Rp 0</span>
                </div>
                <div class="total-final">
                    <span>TOTAL BAYAR</span>
                    <span>Rp ${total.toLocaleString('id-ID')}</span>
                </div>
            </div>
            
            <div class="footer">
                <div style="font-size: 11px; font-weight: bold; margin-bottom: 5px;">*** TERIMA KASIH ***</div>
                <div style="margin-bottom: 3px;">Selamat menikmati hidangan Anda</div>
                <div style="margin-bottom: 3px;">WhatsApp: +62 812 7994 8618</div>
                <div style="margin-bottom: 3px;">Follow IG: @raudhah_resto</div>
                <div style="font-size: 8px; color: #666; margin-top: 8px;">Dicetak: ${new Date().toLocaleString('id-ID')}</div>
            </div>
        </body>
        </html>
    `;
    
    const printWindow = window.open('', '_blank');
    if (printWindow) {
        printWindow.document.write(printContent);
        printWindow.document.close();
        setTimeout(() => {
            printWindow.print();
        }, 300);
    }
}

function sendRequest(action) {
    if (isProcessing) return;
    
    isProcessing = true;
    
    // Show loading state
    const actionBtn = action === 'save_order' ? 
        document.getElementById('save-order-btn') : 
        document.getElementById('bayar-btn');
    
    const originalText = actionBtn.innerHTML;
    actionBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-1"></i>Processing...';
    actionBtn.disabled = true;
    
    const data = {
        meja: nomorMeja,
        items: orderItems,
        metode_bayar: document.getElementById('metode-bayar').value,
        action: action,
        _token: document.querySelector('meta[name="csrf-token"]').getAttribute('content')
    };
    
    fetch('/kasir/transaksi/store', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify(data)
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showAlert(action === 'save_order' ? 'Pesanan disimpan!' : 'Pembayaran berhasil!', 'success');
            orderItems = [];
            updateOrderDisplay();
            
            setTimeout(() => {
                window.location.href = '/kasir/meja';
            }, 1500);
        } else {
            // Handle different types of errors
            if (data.stock_errors && data.stock_errors.length > 0) {
                // Show detailed stock error information
                let errorContent = '<div class="space-y-2">';
                data.stock_errors.forEach(error => {
                    errorContent += `
                        <div class="bg-red-50 p-3 rounded border border-red-200">
                            <div class="font-medium text-red-800">${error.menu}</div>
                            <div class="text-sm text-red-600">
                                Diminta: ${error.requested}, Tersedia: ${error.max_available}
                            </div>
                        </div>
                    `;
                });
                errorContent += '</div>';
                
                NotificationCard.show({
                    type: 'error',
                    title: 'Stok Tidak Mencukupi',
                    message: 'Beberapa menu tidak dapat dipesan karena stok bahan tidak mencukupi:',
                    content: errorContent,
                    confirmText: 'Mengerti'
                });
            } else {
                showAlert('Error: ' + data.message, 'error');
            }
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showAlert('Terjadi kesalahan sistem', 'error');
    })
    .finally(() => {
        // Restore button state
        actionBtn.innerHTML = originalText;
        actionBtn.disabled = false;
        isProcessing = false;
    });
}

function showAlert(message, type = 'info') {
    // Use the new notification card system
    if (window.NotificationCard) {
        switch(type) {
            case 'success':
                NotificationCard.success(message);
                break;
            case 'error':
                NotificationCard.error(message);
                break;
            case 'warning':
                NotificationCard.warning(message);
                break;
            default:
                NotificationCard.info(message);
        }
    } else {
        // Fallback to old system if notification card not loaded
        const alertDiv = document.createElement('div');
        alertDiv.className = `fixed top-4 right-4 px-4 py-2 rounded-lg shadow-lg z-50 transition-all duration-300 ${
            type === 'success' ? 'bg-green-500' : 
            type === 'error' ? 'bg-red-500' : 
            type === 'warning' ? 'bg-yellow-500' : 'bg-blue-500'
        } text-white`;
        alertDiv.textContent = message;
        
        document.body.appendChild(alertDiv);
        
        setTimeout(() => {
            alertDiv.style.opacity = '0';
            setTimeout(() => {
                if (alertDiv.parentNode) {
                    alertDiv.parentNode.removeChild(alertDiv);
                }
            }, 300);
        }, 3000);
    }
}

// Debounce function to prevent rapid clicks
function debounce(func, wait) {
    let timeout;
    return function executedFunction(...args) {
        const later = () => {
            clearTimeout(timeout);
            func(...args);
        };
        clearTimeout(timeout);
        timeout = setTimeout(later, wait);
    };
}

// Update menu status in real-time
function updateMenuStatus(menuStatus) {
    const menuCard = document.querySelector(`[data-menu-id="${menuStatus.id_menu}"]`);
    if (!menuCard) return;
    
    // Update availability attribute
    menuCard.setAttribute('data-available', menuStatus.is_available ? 'true' : 'false');
    
    // Update visual state
    if (!menuStatus.is_available) {
        // Menu not available - gray out and disable
        menuCard.classList.add('opacity-60');
        menuCard.classList.remove('hover:shadow-md', 'hover:border-orange-200');
        
        const addBtn = menuCard.querySelector('.add-menu-btn');
        if (addBtn) {
            addBtn.disabled = true;
            addBtn.classList.remove('bg-orange-600', 'text-white', 'hover:bg-orange-700');
            addBtn.classList.add('bg-gray-300', 'text-gray-500', 'cursor-not-allowed');
        }
    } else {
        // Menu available - restore normal state
        menuCard.classList.remove('opacity-60');
        menuCard.classList.add('hover:shadow-md', 'hover:border-orange-200');
        
        const addBtn = menuCard.querySelector('.add-menu-btn');
        if (addBtn) {
            addBtn.disabled = false;
            addBtn.classList.remove('bg-gray-300', 'text-gray-500', 'cursor-not-allowed');
            addBtn.classList.add('bg-orange-600', 'text-white', 'hover:bg-orange-700');
        }
    }
    
    // Update status badge
    const statusBadge = menuCard.querySelector('.status-badge');
    if (statusBadge) {
        statusBadge.textContent = menuStatus.status_text;
        statusBadge.className = `status-badge px-2 py-1 text-xs font-medium rounded-full ${menuStatus.status_color}`;
    }
}

// Refresh all menu statuses
function refreshMenuStatuses() {
    fetch('/kasir/transaksi/menu-statuses')
    .then(response => response.json())
    .then(data => {
        if (data.success && data.menu_statuses) {
            data.menu_statuses.forEach(menuStatus => {
                updateMenuStatus(menuStatus);
            });
        }
    })
    .catch(error => {
        console.error('Error refreshing menu statuses:', error);
    });
}

// Confirmation dialog for leaving page with pending order
let hasUnsavedOrder = false;

// Prevent leaving page with unsaved order
window.addEventListener('beforeunload', function(e) {
    if (hasUnsavedOrder) {
        e.preventDefault();
        e.returnValue = 'Anda memiliki pesanan yang belum diselesaikan. Apakah Anda yakin ingin meninggalkan halaman ini?';
        return e.returnValue;
    }
});

// Handle navigation links with confirmation
document.addEventListener('DOMContentLoaded', function() {
    // Add confirmation to navigation links
    const navLinks = document.querySelectorAll('a[href]:not([href^="#"]):not([href^="javascript:"]):not(.no-confirm)');
    
    navLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            if (hasUnsavedOrder && !confirm('Anda memiliki pesanan yang belum diselesaikan. Apakah Anda yakin ingin meninggalkan halaman ini? Pesanan akan dibatalkan.')) {
                e.preventDefault();
                return false;
            }
            
            // If confirmed and has unsaved order, clear it
            if (hasUnsavedOrder) {
                clearOrder();
            }
        });
    });
});

// Function to clear order and restore stock
function clearOrder() {
    if (orderItems.length === 0) return;
    
    // Send request to restore stock
    fetch('/kasir/transaksi/cancel', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({
            order_items: orderItems,
            nomor_meja: nomorMeja
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            console.log('Order cancelled and stock restored');
        }
    })
    .catch(error => {
        console.error('Error cancelling order:', error);
    });
    
    // Clear local order
    orderItems = [];
    hasUnsavedOrder = false;
    updateOrderDisplay();
}

// Periodically refresh menu statuses (every 30 seconds)
setInterval(refreshMenuStatuses, 30000);
</script>
@endpush