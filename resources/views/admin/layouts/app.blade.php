<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Dashboard')</title>

    {{-- Tailwind CSS --}}
    <script src="https://cdn.tailwindcss.com"></script>
    
    {{-- Font Awesome --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    {{-- Chart.js --}}
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        /* Solid orange background */
        html, body {
            background: #ffe0c7ff;
            background-attachment: fixed;
            min-height: 100vh;
            margin: 0;
            padding: 0;
        }
        
        /* Ensure main container also has background */
        .flex.h-screen {
            background: #ffe0c7ff;
            background-attachment: fixed;
            min-height: 100vh;
        }
        
        /* Main content area background */
        main {
            background: #ffe0c7ff;
        }
        
        /* Default icon color - sama dengan icon Raudhah Resto */
        nav a i {
            color: #f97316; /* orange-500 default - sama dengan icon utensils */
            transition: color 0.2s ease;
        }
        
        /* Icon hover effects - lebih gelap saat hover */
        nav a:hover i {
            color: #ea580c; /* orange-600 on hover - lebih gelap */
        }
        
        /* Active state icons - lebih gelap untuk menu yang sedang aktif */
        nav a[class*="bg-orange-50"] i {
            color: #ea580c; /* orange-600 untuk menu yang sedang aktif - lebih gelap */
        }
        
        /* Active menu yang di-hover - paling gelap */
        nav a[class*="bg-orange-50"]:hover i {
            color: #c2410c; /* orange-700 untuk active + hover - paling gelap */
        }
        
        /* Hide all scrollbars but keep functionality */
        * {
            scrollbar-width: none; /* Firefox */
            -ms-overflow-style: none; /* Internet Explorer 10+ */
        }
        
        *::-webkit-scrollbar {
            display: none; /* WebKit browsers */
        }
        
        /* Ensure scrolling still works */
        html, body {
            overflow: auto;
        }
        
        /* Prevent white gaps on scroll */
        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            width: 100vw;
            height: 100vh;
            background: #ffe0c7ff;
            z-index: -1;
            pointer-events: none;
        }
        
        /* Mobile sidebar overlay */
        .sidebar-overlay {
            transition: opacity 0.3s ease;
        }
        .sidebar-mobile {
            transition: transform 0.3s ease;
        }
        
        /* Card hover effect */
        .card-hover:hover {
            transform: translateY(-2px);
            transition: all 0.3s ease;
        }
    </style>
</head>
<body>

    <div class="flex h-screen main-container">
        {{-- MOBILE SIDEBAR OVERLAY --}}
        <div id="sidebar-overlay" class="fixed inset-0 bg-black bg-opacity-50 z-40 lg:hidden hidden sidebar-overlay"></div>

        {{-- SIDEBAR --}}
        <div id="sidebar" class="fixed lg:static inset-y-0 left-0 z-50 w-64 bg-white shadow-2xl transform -translate-x-full lg:translate-x-0 sidebar-mobile lg:block">
            <div class="p-4 lg:p-6 border-b border-gray-200 flex items-center justify-between" style="min-height: 88px;">
                <h2 class="text-xl lg:text-2xl font-bold text-gray-800 flex items-center">
                    <i class="fas fa-utensils mr-2 lg:mr-3 text-xl lg:text-2xl" style="color: #f97316;"></i>
                    <span class="hidden sm:block">Raudhah Resto</span>
                </h2>
                {{-- Close button for mobile --}}
                <button id="close-sidebar" class="lg:hidden text-gray-500 hover:text-gray-700">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>
            
            <nav class="py-4 lg:py-6 overflow-y-auto h-full pb-20">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center px-4 lg:px-6 py-3 text-gray-700 hover:bg-orange-50 hover:text-orange-600 {{ request()->routeIs('admin.dashboard') ? 'bg-orange-50 text-orange-600 border-r-2 border-orange-600' : '' }}">
                    <i class="fas fa-tachometer-alt mr-3 w-5"></i>
                    <span>Dashboard</span>
                </a>
                
                <div class="mt-4">
                    <div class="px-4 lg:px-6 py-2 text-xs font-semibold text-gray-400 uppercase tracking-wider">
                        Menu & Bahan
                    </div>
                    <a href="{{ route('admin.menubahan.kategori.index') }}" class="flex items-center px-4 lg:px-6 py-3 text-gray-700 hover:bg-orange-50 hover:text-orange-600 {{ request()->routeIs('admin.menubahan.kategori.*') ? 'bg-orange-50 text-orange-600 border-r-2 border-orange-600' : '' }}">
                        <i class="fas fa-tags mr-3 w-5"></i>
                        <span>Kategori Menu</span>
                    </a>
                    <a href="{{ route('admin.menubahan.menu.index') }}" class="flex items-center px-4 lg:px-6 py-3 text-gray-700 hover:bg-orange-50 hover:text-orange-600 {{ request()->routeIs('admin.menubahan.menu.*') ? 'bg-orange-50 text-orange-600 border-r-2 border-orange-600' : '' }}">
                        <i class="fas fa-hamburger mr-3 w-5"></i>
                        <span>Menu</span>
                    </a>
                    <a href="{{ route('admin.menubahan.bahan.index') }}" class="flex items-center px-4 lg:px-6 py-3 text-gray-700 hover:bg-orange-50 hover:text-orange-600 {{ request()->routeIs('admin.menubahan.bahan.*') ? 'bg-orange-50 text-orange-600 border-r-2 border-orange-600' : '' }}">
                        <i class="fas fa-boxes mr-3 w-5"></i>
                        <span>Bahan</span>
                    </a>
                </div>

                <div class="mt-4">
                    <div class="px-4 lg:px-6 py-2 text-xs font-semibold text-gray-400 uppercase tracking-wider">
                        Perusahaan
                    </div>
                    <a href="{{ route('admin.perusahaan.karyawan.index') }}" class="flex items-center px-4 lg:px-6 py-3 text-gray-700 hover:bg-orange-50 hover:text-orange-600 {{ request()->routeIs('admin.perusahaan.karyawan.*') ? 'bg-orange-50 text-orange-600 border-r-2 border-orange-600' : '' }}">
                        <i class="fas fa-users mr-3 w-5"></i>
                        <span>Karyawan</span>
                    </a>
                    <a href="{{ route('admin.perusahaan.supplier.index') }}" class="flex items-center px-4 lg:px-6 py-3 text-gray-700 hover:bg-orange-50 hover:text-orange-600 {{ request()->routeIs('admin.perusahaan.supplier.*') ? 'bg-orange-50 text-orange-600 border-r-2 border-orange-600' : '' }}">
                        <i class="fas fa-truck mr-3 w-5"></i>
                        <span>Supplier</span>
                    </a>
                </div>

                <div class="mt-4">
                    <div class="px-4 lg:px-6 py-2 text-xs font-semibold text-gray-400 uppercase tracking-wider">
                        Pembelian
                    </div>
                    <a href="{{ route('admin.transaksi-beli.index') }}" class="flex items-center px-4 lg:px-6 py-3 text-gray-700 hover:bg-orange-50 hover:text-orange-600 {{ request()->routeIs('admin.transaksi-beli.*') ? 'bg-orange-50 text-orange-600 border-r-2 border-orange-600' : '' }}">
                        <i class="fas fa-shopping-bag mr-3 w-5"></i>
                        <span>Beli Bahan</span>
                    </a>
                </div>

                <div class="mt-4">
                    <div class="px-4 lg:px-6 py-2 text-xs font-semibold text-gray-400 uppercase tracking-wider">
                        Transaksi
                    </div>
                    <a href="{{ route('admin.transaksi.index') }}" class="flex items-center px-4 lg:px-6 py-3 text-gray-700 hover:bg-orange-50 hover:text-orange-600 {{ request()->routeIs('admin.transaksi.*') ? 'bg-orange-50 text-orange-600 border-r-2 border-orange-600' : '' }}">
                        <i class="fas fa-cash-register mr-3 w-5"></i>
                        <span>Kelola Transaksi</span>
                    </a>
                </div>

                <div class="mt-4">
                    <div class="px-4 lg:px-6 py-2 text-xs font-semibold text-gray-400 uppercase tracking-wider">
                        Laporan
                    </div>
                    <a href="{{ route('admin.laporan') }}" class="flex items-center px-4 lg:px-6 py-3 text-gray-700 hover:bg-orange-50 hover:text-orange-600 {{ request()->routeIs('admin.laporan*') ? 'bg-orange-50 text-orange-600 border-r-2 border-orange-600' : '' }}">
                        <i class="fas fa-chart-bar mr-3 w-5"></i>
                        <span>Laporan</span>
                    </a>
                </div>
            </nav>
        </div>

        {{-- MAIN CONTENT --}}
        <div class="flex-1 flex flex-col lg:ml-0">
            {{-- HEADER --}}
            <header class="bg-white shadow-lg border-b border-gray-200 px-4 lg:px-6 py-4">
                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        {{-- Mobile menu button --}}
                        <button id="mobile-menu-button" class="lg:hidden mr-3 text-gray-500 hover:text-gray-700">
                            <i class="fas fa-bars text-xl"></i>
                        </button>
                        <div>
                            <h1 class="text-lg lg:text-2xl font-semibold text-gray-800">
                                @yield('header', 'Dashboard')
                            </h1>
                            <p class="text-xs lg:text-sm text-gray-600 mt-1 hidden sm:block">
                                @yield('subtitle', 'Selamat datang di panel admin')
                            </p>
                        </div>
                    </div>
                    
                    <div class="flex items-center space-x-2 lg:space-x-4">
                        <div class="text-right hidden sm:block">
                            <div class="text-sm font-medium text-gray-800">{{ auth()->user()->nama }}</div>
                            <div class="text-xs text-gray-500">{{ auth()->user()->role }}</div>
                        </div>
                        <div class="relative">
                            <button class="flex items-center space-x-2 text-gray-700 hover:text-gray-900">
                                <div class="w-8 h-8 bg-orange-500 rounded-full flex items-center justify-center">
                                    <i class="fas fa-user text-white text-sm"></i>
                                </div>
                            </button>
                        </div>
                        <form method="POST" action="{{ route('logout') }}" class="inline logout-form">
                            @csrf
                            <button type="button" class="text-gray-500 hover:text-red-600 transition-colors p-2 logout-btn" title="Keluar">
                                <i class="fas fa-sign-out-alt"></i>
                            </button>
                        </form>
                    </div>
                </div>
            </header>

            {{-- CONTENT --}}
            <main class="flex-1 overflow-y-auto p-4 lg:p-6">
                {{-- Flash Messages --}}
                @if(session('success'))
                    <div class="bg-green-50 border border-green-400 text-green-700 px-4 py-3 rounded-lg mb-4 lg:mb-6">
                        <i class="fas fa-check-circle mr-2"></i>
                        {{ session('success') }}
                    </div>
                @endif

                @if(session('error'))
                    <div class="bg-red-50 border border-red-400 text-red-700 px-4 py-3 rounded-lg mb-4 lg:mb-6">
                        <i class="fas fa-exclamation-circle mr-2"></i>
                        {{ session('error') }}
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    {{-- Mobile Sidebar JavaScript --}}
    <script>
        const mobileMenuButton = document.getElementById('mobile-menu-button');
        const sidebar = document.getElementById('sidebar');
        const sidebarOverlay = document.getElementById('sidebar-overlay');
        const closeSidebar = document.getElementById('close-sidebar');

        function openSidebar() {
            sidebar.classList.remove('-translate-x-full');
            sidebarOverlay.classList.remove('hidden');
        }

        function closeSidebarFn() {
            sidebar.classList.add('-translate-x-full');
            sidebarOverlay.classList.add('hidden');
        }

        mobileMenuButton.addEventListener('click', openSidebar);
        closeSidebar.addEventListener('click', closeSidebarFn);
        sidebarOverlay.addEventListener('click', closeSidebarFn);

        // Close sidebar when clicking on a link (mobile)
        const sidebarLinks = sidebar.querySelectorAll('a');
        sidebarLinks.forEach(link => {
            link.addEventListener('click', () => {
                if (window.innerWidth < 1024) {
                    closeSidebarFn();
                }
            });
        });

        // Logout confirmation
        document.addEventListener('DOMContentLoaded', function() {
            const logoutBtn = document.querySelector('.logout-btn');
            const logoutForm = document.querySelector('.logout-form');
            
            if (logoutBtn && logoutForm) {
                logoutBtn.addEventListener('click', function(e) {
                    e.preventDefault();
                    
                    NotificationCard.show({
                        type: 'warning',
                        title: 'Konfirmasi Logout',
                        message: 'Apakah Anda yakin ingin keluar dari sistem?',
                        showCancel: true,
                        confirmText: 'Ya, Keluar',
                        cancelText: 'Batal',
                        onConfirm: function() {
                            logoutForm.submit();
                        }
                    });
                });
            }
        });
    </script>

    {{-- Scripts --}}
    @stack('scripts')
    
    {{-- Notification Card Component --}}
    @include('components.notification-card')
</body>
</html>