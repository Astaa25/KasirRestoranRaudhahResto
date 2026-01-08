@extends('admin.layouts.app')

@section('header', 'Dashboard Restoran')
@section('subtitle', 'Ringkasan sistem manajemen restoran')

@section('content')

{{-- Welcome Animation Overlay --}}
<div id="welcomeOverlay" class="fixed inset-0 z-[60] flex items-center justify-center {{ session('show_welcome_animation') ? '' : 'hidden' }}" style="background: linear-gradient(120deg, #FFB38A 0%, #FF8C42 30%, #FF6F1E 55%, #FFB347 85%); background-size: 400% 400%; animation: gradientWave 2.5s ease-in-out infinite;">
    <div class="text-center text-white">
        <div class="mb-8">
            <i class="fas fa-utensils text-6xl mb-4 animate-bounce"></i>
            <h1 class="text-4xl font-bold mb-2">Selamat Datang, {{ auth()->user()->nama }}!</h1>
            <p class="text-xl opacity-90">Admin Dashboard Raudhah Resto</p>
        </div>
        <div class="flex items-center justify-center space-x-2">
            <div class="w-3 h-3 bg-white rounded-full animate-pulse"></div>
            <div class="w-3 h-3 bg-white rounded-full animate-pulse" style="animation-delay: 0.2s;"></div>
            <div class="w-3 h-3 bg-white rounded-full animate-pulse" style="animation-delay: 0.4s;"></div>
        </div>
        <p class="mt-4 text-sm opacity-75">Memuat dashboard...</p>
    </div>
</div>

{{-- Statistics Cards --}}
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8 dashboard-content" style="{{ session('show_welcome_animation') ? 'opacity: 0; transform: translateY(20px);' : 'opacity: 1; transform: translateY(0);' }}">
    <div class="bg-white rounded-lg shadow-sm p-6 card-hover">
        <div class="flex items-center">
            <div class="p-3 rounded-full bg-blue-100 text-blue-600">
                <i class="fas fa-users text-xl"></i>
            </div>
            <div class="ml-4">
                <p class="text-sm font-medium text-gray-600">Total Karyawan</p>
                <p class="text-2xl font-semibold text-gray-900">{{ $stats['total_karyawan'] }}</p>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow-sm p-6 card-hover">
        <div class="flex items-center">
            <div class="p-3 rounded-full bg-green-100 text-green-600">
                <i class="fas fa-hamburger text-xl"></i>
            </div>
            <div class="ml-4">
                <p class="text-sm font-medium text-gray-600">Total Menu</p>
                <p class="text-2xl font-semibold text-gray-900">{{ $stats['total_menu'] }}</p>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow-sm p-6 card-hover">
        <div class="flex items-center">
            <div class="p-3 rounded-full bg-purple-100 text-purple-600">
                <i class="fas fa-boxes text-xl"></i>
            </div>
            <div class="ml-4">
                <p class="text-sm font-medium text-gray-600">Total Bahan</p>
                <p class="text-2xl font-semibold text-gray-900">{{ $stats['total_bahan'] }}</p>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow-sm p-6 card-hover">
        <div class="flex items-center">
            <div class="p-3 rounded-full bg-orange-100 text-orange-600">
                <i class="fas fa-truck text-xl"></i>
            </div>
            <div class="ml-4">
                <p class="text-sm font-medium text-gray-600">Total Supplier</p>
                <p class="text-2xl font-semibold text-gray-900">{{ $stats['total_supplier'] }}</p>
            </div>
        </div>
    </div>
</div>

{{-- Revenue Cards --}}
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8 dashboard-content" style="{{ session('show_welcome_animation') ? 'opacity: 0; transform: translateY(20px);' : 'opacity: 1; transform: translateY(0);' }}">
    <div class="bg-gradient-to-r from-blue-500 to-blue-600 rounded-lg shadow-sm p-6 text-white">
        <div class="flex flex-col items-center justify-center text-center h-full">
            <i class="fas fa-receipt text-4xl text-blue-200 mb-3"></i>
            <p class="text-blue-100 text-sm mb-2">Transaksi Hari Ini</p>
            <p class="text-3xl font-bold">{{ $stats['total_transaksi_hari_ini'] }}</p>
        </div>
    </div>

    <div class="bg-gradient-to-r from-green-500 to-green-600 rounded-lg shadow-sm p-6 text-white">
        <div class="flex flex-col items-center justify-center text-center h-full">
            <i class="fas fa-money-bill-wave text-4xl text-green-200 mb-3"></i>
            <p class="text-green-100 text-sm mb-2">Pendapatan Hari Ini</p>
            <p class="text-3xl font-bold">Rp {{ number_format($stats['pendapatan_hari_ini'], 0, ',', '.') }}</p>
        </div>
    </div>

    <div class="bg-gradient-to-r from-purple-500 to-purple-600 rounded-lg shadow-sm p-6 text-white">
        <div class="flex flex-col items-center justify-center text-center h-full">
            <i class="fas fa-chart-line text-4xl text-purple-200 mb-3"></i>
            <p class="text-purple-100 text-sm mb-2">Pendapatan Bulan Ini</p>
            <p class="text-3xl font-bold">Rp {{ number_format($stats['pendapatan_bulan_ini'], 0, ',', '.') }}</p>
        </div>
    </div>

    <div class="bg-orange-500 rounded-lg shadow-sm p-6 text-white">
        <div class="flex flex-col items-center justify-center text-center h-full">
            <i class="fas fa-wallet text-4xl text-orange-200 mb-3"></i>
            <p class="text-orange-100 text-sm mb-2">Saldo Kas</p>
            <p class="text-3xl font-bold">{{ $kas ? $kas->getFormattedSaldo() : 'Rp 0' }}</p>
            <p class="text-xs text-orange-200 mt-1">Real-time dari transaksi</p>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8 dashboard-content" style="{{ session('show_welcome_animation') ? 'opacity: 0; transform: translateY(20px);' : 'opacity: 1; transform: translateY(0);' }}">
    {{-- Stock Alerts --}}
    <div class="bg-white rounded-lg shadow-sm">
        <div class="p-6 border-b border-gray-200">
            <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                <i class="fas fa-exclamation-triangle text-yellow-500 mr-2"></i>
                Peringatan Stok
            </h3>
        </div>
        <div class="p-6">
            @if($outOfStockBahans->count() > 0 || $lowStockBahans->count() > 0)
                <div class="max-h-60 overflow-y-auto scrollbar-hide">
                    {{-- Stok Habis --}}
                    @if($outOfStockBahans->count() > 0)
                        <h4 class="text-sm font-medium text-red-600 mb-2">Stok Habis ({{ $outOfStockBahans->count() }})</h4>
                        @foreach($outOfStockBahans as $bahan)
                            <div class="flex items-center justify-between py-2 border-b border-gray-100">
                                <div>
                                    <p class="text-sm font-medium text-gray-900">{{ $bahan->nama_bahan }}</p>
                                    <p class="text-xs text-gray-500">{{ $bahan->supplier->nama_supplier }}</p>
                                </div>
                                <span class="px-2 py-1 text-xs font-medium bg-red-100 text-red-800 rounded-full">
                                    Habis
                                </span>
                            </div>
                        @endforeach
                    @endif

                    {{-- Spasi antara Stok Habis dan Stok Menipis --}}
                    @if($outOfStockBahans->count() > 0 && $lowStockBahans->count() > 0)
                        <div class="my-4"></div>
                    @endif

                    {{-- Stok Menipis --}}
                    @if($lowStockBahans->count() > 0)
                        <h4 class="text-sm font-medium text-yellow-600 mb-2">Stok Menipis ({{ $lowStockBahans->count() }})</h4>
                        @foreach($lowStockBahans as $bahan)
                            <div class="flex items-center justify-between py-2 border-b border-gray-100 last:border-b-0">
                                <div>
                                    <p class="text-sm font-medium text-gray-900">{{ $bahan->nama_bahan }}</p>
                                    <p class="text-xs text-gray-500">Sisa: {{ number_format($bahan->stok, 3, ',', '.') }} {{ $bahan->satuan }}</p>
                                </div>
                                <span class="px-2 py-1 text-xs font-medium bg-yellow-100 text-yellow-800 rounded-full">
                                    Menipis
                                </span>
                            </div>
                        @endforeach
                    @endif
                </div>
            @else
                <div class="text-center py-4">
                    <i class="fas fa-check-circle text-green-500 text-3xl mb-2"></i>
                    <p class="text-gray-500">Semua stok bahan dalam kondisi baik</p>
                </div>
            @endif
        </div>
    </div>

    {{-- Menu Status --}}
    <div class="bg-white rounded-lg shadow-sm">
        <div class="p-6 border-b border-gray-200">
            <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                <i class="fas fa-hamburger text-orange-500 mr-2"></i>
                Status Menu
            </h3>
        </div>
        <div class="p-6">
            @if($unavailableMenus->count() > 0 || (isset($limitedMenus) && $limitedMenus->count() > 0))
                <div class="max-h-60 overflow-y-auto scrollbar-hide">
                    {{-- Menu Tidak Tersedia --}}
                    @if($unavailableMenus->count() > 0)
                        <h4 class="text-sm font-medium text-red-600 mb-2">Menu Tidak Tersedia ({{ $unavailableMenus->count() }})</h4>
                        @foreach($unavailableMenus as $menu)
                            <div class="flex items-center justify-between py-2 border-b border-gray-100">
                                <div>
                                    <p class="text-sm font-medium text-gray-900">{{ $menu->nama_menu }}</p>
                                    <p class="text-xs text-gray-500">{{ $menu->kategori->nama_kategori }}</p>
                                </div>
                                <span class="px-2 py-1 text-xs font-medium bg-red-100 text-red-800 rounded-full">
                                    Tidak Tersedia
                                </span>
                            </div>
                        @endforeach
                    @endif

                    {{-- Spasi antara Menu Tidak Tersedia dan Menu Terbatas --}}
                    @if($unavailableMenus->count() > 0 && isset($limitedMenus) && $limitedMenus->count() > 0)
                        <div class="my-4"></div>
                    @endif

                    {{-- Menu Terbatas --}}
                    @if(isset($limitedMenus) && $limitedMenus->count() > 0)
                        <h4 class="text-sm font-medium text-yellow-600 mb-2">Menu Terbatas ({{ $limitedMenus->count() }})</h4>
                        @foreach($limitedMenus as $menu)
                            <div class="flex items-center justify-between py-2 border-b border-gray-100 last:border-b-0">
                                <div>
                                    <p class="text-sm font-medium text-gray-900">{{ $menu->nama_menu }}</p>
                                    <p class="text-xs text-gray-500">{{ $menu->kategori->nama_kategori }}</p>
                                </div>
                                <span class="px-2 py-1 text-xs font-medium bg-yellow-100 text-yellow-800 rounded-full">
                                    Terbatas
                                </span>
                            </div>
                        @endforeach
                    @endif
                </div>
            @else
                <div class="text-center py-4">
                    <i class="fas fa-check-circle text-green-500 text-3xl mb-2"></i>
                    <p class="text-gray-500">Semua menu tersedia</p>
                </div>
            @endif
        </div>
    </div>
</div>

{{-- Charts Section --}}
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8 dashboard-content" style="{{ session('show_welcome_animation') ? 'opacity: 0; transform: translateY(20px);' : 'opacity: 1; transform: translateY(0);' }}">
    {{-- Pendapatan 7 Hari Terakhir --}}
    <div class="bg-white rounded-lg shadow-sm p-6">
        <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
            <i class="fas fa-chart-line text-orange-500 mr-2"></i>
            Pendapatan 7 Hari Terakhir
        </h3>
        <div style="height: 300px; position: relative;">
            <canvas id="pendapatanChart"></canvas>
        </div>
    </div>

    {{-- Hari Paling Ramai --}}
    <div class="bg-white rounded-lg shadow-sm p-6">
        <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
            <i class="fas fa-calendar-day text-orange-500 mr-2"></i>
            Hari Paling Ramai (30 Hari Terakhir)
        </h3>
        <div style="height: 300px; position: relative;">
            <canvas id="hariRamaiChart"></canvas>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 dashboard-content" style="{{ session('show_welcome_animation') ? 'opacity: 0; transform: translateY(20px);' : 'opacity: 1; transform: translateY(0);' }}">
    {{-- Recent Transactions --}}
    <div class="bg-white rounded-lg shadow-sm">
        <div class="p-6 border-b border-gray-200">
            <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                <i class="fas fa-history text-green-500 mr-2"></i>
                Transaksi Terbaru
            </h3>
        </div>
        <div class="p-6">
            @if($recentTransactions->count() > 0)
                @foreach($recentTransactions as $transaksi)
                    <div class="flex items-center justify-between py-3 border-b border-gray-100 last:border-b-0">
                        <div>
                            <p class="text-sm font-medium text-gray-900">#{{ $transaksi->id }}</p>
                            <p class="text-xs text-gray-500">{{ $transaksi->karyawan->nama }} • {{ $transaksi->tanggal_transaksi->format('d/m/Y H:i') }}</p>
                        </div>
                        <div class="text-right">
                            <p class="text-sm font-medium text-gray-900">Rp {{ number_format($transaksi->total_harga, 0, ',', '.') }}</p>
                            <p class="text-xs text-gray-500">{{ $transaksi->metode_bayar }}</p>
                        </div>
                    </div>
                @endforeach
            @else
                <div class="text-center py-4">
                    <i class="fas fa-receipt text-gray-400 text-3xl mb-2"></i>
                    <p class="text-gray-500">Belum ada transaksi</p>
                </div>
            @endif
        </div>
    </div>

    {{-- Top Selling Menus --}}
    <div class="bg-white rounded-lg shadow-sm">
        <div class="p-6 border-b border-gray-200">
            <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                <i class="fas fa-star text-yellow-500 mr-2"></i>
                Menu Terlaris Bulan Ini
            </h3>
        </div>
        <div class="p-6">
            @if($topMenus->count() > 0)
                @foreach($topMenus as $index => $menu)
                    <div class="flex items-center justify-between py-3 border-b border-gray-100 last:border-b-0">
                        <div class="flex items-center">
                            <div class="w-8 h-8 bg-yellow-100 text-yellow-600 rounded-full flex items-center justify-center text-sm font-bold mr-3">
                                {{ $index + 1 }}
                            </div>
                            <div>
                                <p class="text-sm font-medium text-gray-900">{{ $menu->nama_menu }}</p>
                                <p class="text-xs text-gray-500">Rp {{ number_format($menu->harga, 0, ',', '.') }}</p>
                            </div>
                        </div>
                        <div class="text-right">
                            <p class="text-sm font-medium text-gray-900">{{ $menu->transaksi_details_sum_jumlah ?? 0 }}</p>
                            <p class="text-xs text-gray-500">porsi terjual</p>
                        </div>
                    </div>
                @endforeach
            @else
                <div class="text-center py-4">
                    <i class="fas fa-chart-bar text-gray-400 text-3xl mb-2"></i>
                    <p class="text-gray-500">Belum ada data penjualan</p>
                </div>
            @endif
        </div>
    </div>
</div>

@endsection

@push('styles')
<style>
/* Hide scrollbar but keep functionality */
.scrollbar-hide {
    -ms-overflow-style: none;
    scrollbar-width: none;
}
.scrollbar-hide::-webkit-scrollbar {
    display: none;
}

/* Global scrollbar hiding for all elements */
html, body {
    scrollbar-width: none;
    -ms-overflow-style: none;
}
html::-webkit-scrollbar, body::-webkit-scrollbar {
    display: none;
}

@keyframes gradientWave {
    0% {
        background-position: 0% 50%;
    }
    50% {
        background-position: 100% 50%;
    }
    100% {
        background-position: 0% 50%;
    }
}
</style>
@endpush

@push('scripts')
<script>
// Welcome Animation - Only show after login
document.addEventListener('DOMContentLoaded', function() {
    const welcomeOverlay = document.getElementById('welcomeOverlay');
    const dashboardContent = document.querySelectorAll('.dashboard-content');
    
    // Check if should show welcome animation (only after login)
    const showAnimation = @json(session('show_welcome_animation', false));
    
    if (showAnimation) {
        // Add transition styles to overlay
        welcomeOverlay.style.transition = 'all 0.5s ease';
        
        // Hide welcome overlay after 2.5 seconds
        setTimeout(() => {
            welcomeOverlay.style.opacity = '0';
            welcomeOverlay.style.transform = 'scale(0.9)';
            
            setTimeout(() => {
                welcomeOverlay.style.display = 'none';
                
                // Animate dashboard content
                dashboardContent.forEach((element, index) => {
                    setTimeout(() => {
                        element.style.transition = 'all 0.6s ease';
                        element.style.opacity = '1';
                        element.style.transform = 'translateY(0)';
                    }, index * 200);
                });
            }, 500);
        }, 2500);
    }
});

// Chart untuk Pendapatan 7 Hari Terakhir
const pendapatanCtx = document.getElementById('pendapatanChart').getContext('2d');
const pendapatanChart = new Chart(pendapatanCtx, {
    type: 'line',
    data: {
        labels: @json($chartData['pendapatan_harian']['labels']),
        datasets: [{
            label: 'Pendapatan (Rp)',
            data: @json($chartData['pendapatan_harian']['data']),
            borderColor: 'rgb(249, 115, 22)',
            backgroundColor: 'rgba(249, 115, 22, 0.1)',
            borderWidth: 2,
            fill: true,
            tension: 0.4
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        scales: {
            y: {
                beginAtZero: true,
                ticks: {
                    callback: function(value) {
                        return 'Rp ' + value.toLocaleString('id-ID');
                    }
                }
            }
        },
        plugins: {
            tooltip: {
                callbacks: {
                    label: function(context) {
                        return 'Pendapatan: Rp ' + context.parsed.y.toLocaleString('id-ID');
                    }
                }
            }
        }
    }
});

// Chart untuk Hari Paling Ramai
const hariRamaiCtx = document.getElementById('hariRamaiChart').getContext('2d');
const hariRamaiChart = new Chart(hariRamaiCtx, {
    type: 'bar',
    data: {
        labels: @json($chartData['hari_ramai']['labels']),
        datasets: [{
            label: 'Jumlah Transaksi',
            data: @json($chartData['hari_ramai']['data']),
            backgroundColor: [
                'rgba(249, 115, 22, 0.9)',
                'rgba(251, 146, 60, 0.8)',
                'rgba(253, 186, 116, 0.8)',
                'rgba(254, 215, 170, 0.8)',
                'rgba(255, 237, 213, 0.8)',
                'rgba(234, 88, 12, 0.8)',
                'rgba(194, 65, 12, 0.8)'
            ],
            borderColor: [
                'rgba(249, 115, 22, 1)',
                'rgba(251, 146, 60, 1)',
                'rgba(253, 186, 116, 1)',
                'rgba(254, 215, 170, 1)',
                'rgba(255, 237, 213, 1)',
                'rgba(234, 88, 12, 1)',
                'rgba(194, 65, 12, 1)'
            ],
            borderWidth: 1
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        scales: {
            y: {
                beginAtZero: true,
                ticks: {
                    stepSize: 1
                }
            }
        },
        plugins: {
            legend: {
                display: false
            },
            tooltip: {
                callbacks: {
                    label: function(context) {
                        return context.parsed.y + ' transaksi';
                    }
                }
            }
        }
    }
});

// Real-time dashboard updates
let dashboardUpdateInterval;

function updateDashboardStats() {
    fetch('/admin/dashboard/stats', {
        method: 'GET',
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Update transaction count
            const transaksiElement = document.querySelector('[data-stat="transaksi-hari-ini"]');
            if (transaksiElement) {
                transaksiElement.textContent = data.stats.total_transaksi_hari_ini;
            }
            
            // Update revenue
            const pendapatanElement = document.querySelector('[data-stat="pendapatan-hari-ini"]');
            if (pendapatanElement) {
                pendapatanElement.textContent = 'Rp ' + data.stats.pendapatan_hari_ini.toLocaleString('id-ID');
            }
            
            // Update kas balance
            const kasElement = document.querySelector('[data-stat="saldo-kas"]');
            if (kasElement && data.kas) {
                kasElement.textContent = data.kas.formatted_saldo;
            }
            
            // Update stock alerts if any
            if (data.stock_alerts && data.stock_alerts.length > 0) {
                showStockAlert(data.stock_alerts);
            }
        }
    })
    .catch(error => {
        console.error('Dashboard update error:', error);
    });
}

function showStockAlert(alerts) {
    // Only show if there are critical alerts (out of stock)
    const criticalAlerts = alerts.filter(alert => alert.type === 'out_of_stock');
    
    if (criticalAlerts.length > 0) {
        NotificationCard.show({
            type: 'error',
            theme: 'admin',
            title: 'Stok Habis!',
            message: `${criticalAlerts.length} bahan kehabisan stok. Segera lakukan pembelian.`,
            confirmText: 'Lihat Detail',
            onConfirm: function() {
                window.location.href = '{{ route("admin.menubahan.bahan.index") }}';
            }
        });
    }
}

// Start real-time updates when page loads
setTimeout(() => {
    // Update dashboard stats every 30 seconds
    dashboardUpdateInterval = setInterval(updateDashboardStats, 30000);
    
    // Add data attributes to elements for easy updating
    const transaksiElement = document.querySelector('.grid .bg-gradient-to-r.from-blue-500 .text-3xl');
    if (transaksiElement) {
        transaksiElement.setAttribute('data-stat', 'transaksi-hari-ini');
    }
    
    const pendapatanElement = document.querySelector('.grid .bg-gradient-to-r.from-green-500 .text-3xl');
    if (pendapatanElement) {
        pendapatanElement.setAttribute('data-stat', 'pendapatan-hari-ini');
    }
    
    const kasElement = document.querySelector('.grid .bg-orange-500 .text-3xl');
    if (kasElement) {
        kasElement.setAttribute('data-stat', 'saldo-kas');
    }
    
    // Check for low stock items and show notification
    @if(isset($stats['bahan_stok_rendah']) && $stats['bahan_stok_rendah'] > 0)
        // Show low stock notification
        setTimeout(() => {
            NotificationCard.show({
                type: 'warning',
                theme: 'admin',
                title: 'Peringatan Stok Rendah',
                message: 'Ada {{ $stats["bahan_stok_rendah"] }} bahan dengan stok rendah. Segera lakukan pembelian untuk menghindari kehabisan stok.',
                confirmText: 'Lihat Bahan',
                onConfirm: function() {
                    window.location.href = '{{ route("admin.menubahan.bahan.index") }}';
                }
            });
        }, 2000);
    @endif
}, 3000); // Start after welcome animation

// Clean up interval when page unloads
window.addEventListener('beforeunload', function() {
    if (dashboardUpdateInterval) {
        clearInterval(dashboardUpdateInterval);
    }
});
</script>
@endpush