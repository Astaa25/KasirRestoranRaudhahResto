<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Raudhah Resto - Cita Rasa Autentik</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* Hide scrollbars */
        ::-webkit-scrollbar {
            display: none;
        }
        
        html {
            -ms-overflow-style: none;
            scrollbar-width: none;
            scroll-behavior: smooth;
        }
        
        body {
            -ms-overflow-style: none;
            scrollbar-width: none;
            margin: 0;
            padding: 0;
        }
        
        /* Ensure page starts from top */
        html, body {
            overflow-x: hidden;
        }
        
        /* Loading Screen */
        .loading-screen {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, #f97316, #ea580c);
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            z-index: 9999;
            transition: opacity 0.5s ease-out, visibility 0.5s ease-out;
        }
        
        .loading-screen.hidden {
            opacity: 0;
            visibility: hidden;
        }
        
        /* Prevent scroll during loading */
        body.loading {
            overflow: hidden;
            position: fixed;
            width: 100%;
            height: 100%;
        }
        
        .loading-logo {
            font-size: 3rem;
            font-weight: bold;
            color: white;
            margin-bottom: 2rem;
            animation: pulse 2s infinite;
        }
        
        .loading-spinner {
            width: 50px;
            height: 50px;
            border: 4px solid rgba(255, 255, 255, 0.3);
            border-top: 4px solid white;
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }
        
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        
        @keyframes pulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.05); }
        }
        
        /* Enhanced animations */
        .hero-content {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 20px;
            padding: 3rem;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.3);
        }
        
        .hero-bg {
            position: relative;
            overflow: hidden;
            min-height: 100vh;
        }
        
        .hero-bg::before {
            content: '';
            position: absolute;
            top: -10px;
            left: -10px;
            right: -10px;
            bottom: -10px;
            background-image: url('/images/restaurant-bg.jpg');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            filter: blur(4px);
            z-index: -2;
        }
        
        .hero-bg::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(135deg, rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.5));
            z-index: -1;
        }
        
        .glass-card {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        
        .floating-animation {
            animation: float 6s ease-in-out infinite;
        }
        
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-20px); }
        }
        
        .fade-in {
            animation: fadeIn 1s ease-in;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .slide-in-left {
            animation: slideInLeft 0.8s ease-out;
        }
        
        .slide-in-right {
            animation: slideInRight 0.8s ease-out;
        }
        
        @keyframes slideInLeft {
            from { opacity: 0; transform: translateX(-50px); }
            to { opacity: 1; transform: translateX(0); }
        }
        
        @keyframes slideInRight {
            from { opacity: 0; transform: translateX(50px); }
            to { opacity: 1; transform: translateX(0); }
        }
        
        .bounce-in {
            animation: bounceIn 1s ease-out;
        }
        
        @keyframes bounceIn {
            0% { opacity: 0; transform: scale(0.3); }
            50% { opacity: 1; transform: scale(1.05); }
            70% { transform: scale(0.9); }
            100% { opacity: 1; transform: scale(1); }
        }
        
        .scroll-smooth {
            scroll-behavior: smooth;
        }
        
        /* Interactive hover effects */
        .hover-lift {
            transition: all 0.3s ease;
        }
        
        .hover-lift:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
        }
        
        .menu-card {
            transition: all 0.3s ease;
            cursor: pointer;
        }
        
        .menu-card:hover {
            transform: translateY(-5px) scale(1.02);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.15);
        }
        
        .feature-card {
            transition: all 0.3s ease;
        }
        
        .feature-card:hover {
            transform: translateY(-5px);
            background: linear-gradient(135deg, #ffffff, #f8fafc);
        }
        
        /* Typing animation */
        .typing-animation {
            overflow: hidden;
            border-right: 3px solid white;
            white-space: nowrap;
            animation: typing 3s steps(20, end), blink-caret 0.75s step-end infinite;
        }
        
        @keyframes typing {
            from { width: 0; }
            to { width: 100%; }
        }
        
        @keyframes blink-caret {
            from, to { border-color: transparent; }
            50% { border-color: white; }
        }
    </style>
</head>
<body class="scroll-smooth loading">
    <!-- Loading Screen -->
    <div id="loadingScreen" class="loading-screen">
        <div class="loading-logo">
            <i class="fas fa-utensils mr-3 text-orange-500"></i>
            Raudhah Resto
        </div>
        <div class="loading-spinner"></div>
        <p class="text-white mt-4 text-lg">Menyiapkan pengalaman kuliner terbaik...</p>
    </div>

    <!-- Navigation -->
    <nav class="fixed top-0 w-full z-50 bg-white/90 backdrop-blur-md shadow-lg transition-all duration-300" id="navbar">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <h1 class="text-2xl font-bold text-gray-800 hover:text-orange-500 transition-colors cursor-pointer">
                            <i class="fas fa-utensils text-orange-500 mr-2"></i>
                            Raudhah Resto
                        </h1>
                    </div>
                </div>
                
                <div class="hidden md:block">
                    <div class="ml-10 flex items-baseline space-x-4">
                        <a href="#home" class="nav-link text-gray-700 hover:text-orange-500 px-3 py-2 rounded-md text-sm font-medium transition-all duration-300 hover:bg-orange-50">Beranda</a>
                        <a href="#menu" class="nav-link text-gray-700 hover:text-orange-500 px-3 py-2 rounded-md text-sm font-medium transition-all duration-300 hover:bg-orange-50">Menu</a>
                        <a href="#about" class="nav-link text-gray-700 hover:text-orange-500 px-3 py-2 rounded-md text-sm font-medium transition-all duration-300 hover:bg-orange-50">Tentang</a>
                        <a href="#contact" class="nav-link text-gray-700 hover:text-orange-500 px-3 py-2 rounded-md text-sm font-medium transition-all duration-300 hover:bg-orange-50">Kontak</a>
                    </div>
                </div>
                
                <div class="flex items-center space-x-4">
                    <a href="{{ route('login') }}" class="bg-orange-500 hover:bg-orange-600 text-white px-4 py-2 rounded-lg transition-all duration-300 font-medium hover:shadow-lg transform hover:scale-105">
                        <i class="fas fa-sign-in-alt mr-2"></i>Login Staff
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section id="home" class="hero-bg min-h-screen flex items-center justify-center relative">
        <div class="absolute inset-0 bg-gradient-to-b from-transparent to-black/20"></div>
        <div class="relative z-10 text-center text-white px-4">
            <div class="hero-content floating-animation max-w-4xl mx-auto">
                <h1 class="text-5xl md:text-7xl font-bold mb-6 typing-animation" id="heroTitle">
                    Raudhah Resto
                </h1>
                <p class="text-xl md:text-2xl mb-8 max-w-2xl mx-auto slide-in-left" id="heroSubtitle">
                    Nikmati cita rasa autentik dengan pelayanan terbaik di tempat yang nyaman dan elegan
                </p>
                <div class="space-x-4 bounce-in" id="heroButtons">
                    <a href="#menu" class="inline-block bg-orange-500 hover:bg-orange-600 text-white px-8 py-3 rounded-lg text-lg font-semibold transition-all duration-300 transform hover:scale-105 hover:shadow-xl">
                        <i class="fas fa-utensils mr-2"></i>Lihat Menu
                    </a>
                    <a href="#about" class="inline-block border-2 border-white text-white hover:bg-white hover:text-gray-800 px-8 py-3 rounded-lg text-lg font-semibold transition-all duration-300 transform hover:scale-105">
                        <i class="fas fa-info-circle mr-2"></i>Tentang Kami
                    </a>
                </div>
            </div>
        </div>
        
        <!-- Scroll indicator -->
        <div class="absolute bottom-8 left-1/2 transform -translate-x-1/2 text-white animate-bounce cursor-pointer" onclick="scrollToSection('#menu')">
            <i class="fas fa-chevron-down text-2xl hover:text-orange-300 transition-colors"></i>
        </div>
    </section>

    <!-- Features Section -->
    <section class="py-20 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-4xl font-bold text-gray-800 mb-4">Mengapa Memilih Kami?</h2>
                <p class="text-xl text-gray-600 max-w-2xl mx-auto">
                    Kami berkomitmen memberikan pengalaman kuliner terbaik dengan kualitas premium
                </p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="text-center p-8 bg-white rounded-xl shadow-lg hover-lift feature-card">
                    <div class="w-16 h-16 bg-orange-100 rounded-full flex items-center justify-center mx-auto mb-6 bounce-in">
                        <i class="fas fa-star text-orange-500 text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-800 mb-4">Kualitas Premium</h3>
                    <p class="text-gray-600">Menggunakan bahan-bahan segar dan berkualitas tinggi untuk setiap hidangan</p>
                </div>
                
                <div class="text-center p-8 bg-white rounded-xl shadow-lg hover-lift feature-card">
                    <div class="w-16 h-16 bg-orange-100 rounded-full flex items-center justify-center mx-auto mb-6 bounce-in" style="animation-delay: 0.2s;">
                        <i class="fas fa-clock text-orange-500 text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-800 mb-4">Pelayanan Cepat</h3>
                    <p class="text-gray-600">Sistem pemesanan modern yang memastikan makanan tersaji dengan cepat</p>
                </div>
                
                <div class="text-center p-8 bg-white rounded-xl shadow-lg hover-lift feature-card">
                    <div class="w-16 h-16 bg-orange-100 rounded-full flex items-center justify-center mx-auto mb-6 bounce-in" style="animation-delay: 0.4s;">
                        <i class="fas fa-heart text-orange-500 text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-800 mb-4">Suasana Nyaman</h3>
                    <p class="text-gray-600">Tempat yang nyaman dan elegan untuk bersantai bersama keluarga</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Menu Preview Section -->
    <section id="menu" class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-4xl font-bold text-gray-800 mb-4">Menu Unggulan</h2>
                <p class="text-xl text-gray-600 max-w-2xl mx-auto">
                    Cicipi kelezatan menu pilihan kami yang dibuat dengan resep rahasia turun temurun
                </p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <!-- Menu Item 1 -->
                <div class="bg-white rounded-xl shadow-lg overflow-hidden menu-card hover-lift" onclick="showMenuDetail('rendang')">
                    <div class="h-48 overflow-hidden">
                        <img src="{{ asset('images/nasi-rendang-sapi.jpeg') }}" alt="{{ $menuData['rendang']['name'] }}" class="w-full h-full object-cover transition-transform duration-300 hover:scale-110">
                    </div>
                    <div class="p-6">
                        <h3 class="text-xl font-semibold text-gray-800 mb-2">{{ $menuData['rendang']['name'] }}</h3>
                        <p class="text-gray-600 mb-4">{{ $menuData['rendang']['description'] }}</p>
                        <div class="flex justify-between items-center">
                            <span class="text-2xl font-bold text-orange-500">Rp {{ number_format($menuData['rendang']['price'], 0, ',', '.') }}</span>
                            <span class="px-3 py-1 rounded-full text-sm font-medium {{ $menuData['rendang']['status_color'] }}">{{ $menuData['rendang']['status_text'] }}</span>
                        </div>
                    </div>
                </div>
                
                <!-- Menu Item 2 -->
                <div class="bg-white rounded-xl shadow-lg overflow-hidden menu-card hover-lift" onclick="showMenuDetail('ikan_bakar')">
                    <div class="h-48 overflow-hidden">
                        <img src="{{ asset('images/ikan-bakar-sambal-matah.jpeg') }}" alt="{{ $menuData['ikan_bakar']['name'] }}" class="w-full h-full object-cover transition-transform duration-300 hover:scale-110">
                    </div>
                    <div class="p-6">
                        <h3 class="text-xl font-semibold text-gray-800 mb-2">{{ $menuData['ikan_bakar']['name'] }}</h3>
                        <p class="text-gray-600 mb-4">{{ $menuData['ikan_bakar']['description'] }}</p>
                        <div class="flex justify-between items-center">
                            <span class="text-2xl font-bold text-orange-500">Rp {{ number_format($menuData['ikan_bakar']['price'], 0, ',', '.') }}</span>
                            <span class="px-3 py-1 rounded-full text-sm font-medium {{ $menuData['ikan_bakar']['status_color'] }}">{{ $menuData['ikan_bakar']['status_text'] }}</span>
                        </div>
                    </div>
                </div>
                
                <!-- Menu Item 3 -->
                <div class="bg-white rounded-xl shadow-lg overflow-hidden menu-card hover-lift" onclick="showMenuDetail('es_campur')">
                    <div class="h-48 overflow-hidden">
                        <img src="{{ asset('images/es-campur-spesial.jpeg') }}" alt="{{ $menuData['es_campur']['name'] }}" class="w-full h-full object-cover transition-transform duration-300 hover:scale-110">
                    </div>
                    <div class="p-6">
                        <h3 class="text-xl font-semibold text-gray-800 mb-2">{{ $menuData['es_campur']['name'] }}</h3>
                        <p class="text-gray-600 mb-4">{{ $menuData['es_campur']['description'] }}</p>
                        <div class="flex justify-between items-center">
                            <span class="text-2xl font-bold text-orange-500">Rp {{ number_format($menuData['es_campur']['price'], 0, ',', '.') }}</span>
                            <span class="px-3 py-1 rounded-full text-sm font-medium {{ $menuData['es_campur']['status_color'] }}">{{ $menuData['es_campur']['status_text'] }}</span>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="text-center mt-12">
                <p class="text-gray-600 mb-4">Ingin melihat menu lengkap? Hubungi kami atau kunjungi langsung restoran</p>
                <a href="#contact" class="inline-block bg-orange-500 hover:bg-orange-600 text-white px-8 py-3 rounded-lg font-semibold transition-colors">
                    <i class="fas fa-phone mr-2"></i>Hubungi Kami
                </a>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section id="about" class="py-20 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                <div>
                    <h2 class="text-4xl font-bold text-gray-800 mb-6">Tentang Raudhah Resto</h2>
                    <p class="text-lg text-gray-600 mb-6">
                        Raudhah Resto hadir sebagai destinasi kuliner yang menghadirkan cita rasa autentik Indonesia dengan sentuhan modern. 
                        Kami berkomitmen untuk memberikan pengalaman bersantap yang tak terlupakan.
                    </p>
                    <p class="text-lg text-gray-600 mb-8">
                        Dengan menggunakan bahan-bahan segar pilihan dan resep turun temurun, setiap hidangan kami dibuat dengan penuh cinta 
                        dan perhatian terhadap detail.
                    </p>
                    
                    <div class="grid grid-cols-2 gap-6">
                        <div class="text-center">
                            <div class="text-3xl font-bold text-orange-500 mb-2">5+</div>
                            <div class="text-gray-600">Tahun Pengalaman</div>
                        </div>
                        <div class="text-center">
                            <div class="text-3xl font-bold text-orange-500 mb-2">50+</div>
                            <div class="text-gray-600">Menu Pilihan</div>
                        </div>
                        <div class="text-center">
                            <div class="text-3xl font-bold text-orange-500 mb-2">1000+</div>
                            <div class="text-gray-600">Pelanggan Puas</div>
                        </div>
                        <div class="text-center">
                            <div class="text-3xl font-bold text-orange-500 mb-2">4.8</div>
                            <div class="text-gray-600">Rating Bintang</div>
                        </div>
                    </div>
                </div>
                
                <div class="space-y-8">
                    <!-- Testimoni 1 -->
                    <div class="bg-orange-500 rounded-2xl p-8 text-white">
                        <div class="text-center">
                            <i class="fas fa-quote-left text-3xl mb-4 opacity-50"></i>
                            <p class="text-lg mb-4 italic">
                                "Makanan yang lezat, pelayanan yang ramah, dan suasana yang nyaman. 
                                Raudhah Resto benar-benar tempat yang sempurna untuk berkumpul bersama keluarga."
                            </p>
                            <div class="flex items-center justify-center">
                                <div class="w-10 h-10 bg-white/20 rounded-full flex items-center justify-center mr-3">
                                    <i class="fas fa-user text-white"></i>
                                </div>
                                <div>
                                    <div class="font-semibold">Sarah Wijaya</div>
                                    <div class="text-sm opacity-75">Pelanggan Setia</div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Testimoni 2 -->
                    <div class="bg-orange-500 rounded-2xl p-8 text-white">
                        <div class="text-center">
                            <i class="fas fa-quote-left text-3xl mb-4 opacity-50"></i>
                            <p class="text-lg mb-4 italic">
                                "Rendang sapi dan ikan bakar sambal matahnya juara! Rasanya autentik dan porsinya melimpah. 
                                Pasti akan kembali lagi dengan teman-teman."
                            </p>
                            <div class="flex items-center justify-center">
                                <div class="w-10 h-10 bg-white/20 rounded-full flex items-center justify-center mr-3">
                                    <i class="fas fa-user text-white"></i>
                                </div>
                                <div>
                                    <div class="font-semibold">Ahmad Rizki</div>
                                    <div class="text-sm opacity-75">Food Blogger</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section id="contact" class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-4xl font-bold text-gray-800 mb-4">Hubungi Kami</h2>
                <p class="text-xl text-gray-600 max-w-2xl mx-auto">
                    Kami siap melayani Anda dengan sepenuh hati. Jangan ragu untuk menghubungi kami
                </p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="text-center p-8 bg-white rounded-xl shadow-lg hover-lift">
                    <div class="w-16 h-16 bg-orange-100 rounded-full flex items-center justify-center mx-auto mb-6">
                        <i class="fas fa-map-marker-alt text-orange-500 text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-800 mb-4">Alamat</h3>
                    <p class="text-gray-600">
                        Jl. Contoh No. 123, Jakarta<br>
                        Indonesia
                    </p>
                </div>
                
                <div class="text-center p-8 bg-white rounded-xl shadow-lg hover-lift">
                    <div class="w-16 h-16 bg-orange-100 rounded-full flex items-center justify-center mx-auto mb-6">
                        <i class="fas fa-phone text-orange-500 text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-800 mb-4">Telepon</h3>
                    <p class="text-gray-600">
                        <a href="tel:+6281279948618" class="hover:text-orange-500 transition-colors">Telepon    : +62 812 7994 8618</a><br>
                        <a href="https://wa.me/6281279948618" class="hover:text-orange-500 transition-colors">WhatsApp  : +62 812 7994 8618</a>
                    </p>
                </div>
                
                <div class="text-center p-8 bg-white rounded-xl shadow-lg hover-lift">
                    <div class="w-16 h-16 bg-orange-100 rounded-full flex items-center justify-center mx-auto mb-6">
                        <i class="fas fa-clock text-orange-500 text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-800 mb-4">Jam Buka</h3>
                    <p class="text-gray-600">
                        Senin - Jumat: 10:00 - 22:00<br>
                        Sabtu - Minggu: 09:00 - 23:00<br>
                        <span class="text-green-600 font-medium">Buka Setiap Hari</span>
                    </p>
                </div>
            </div>
            
            <div class="mt-16 text-center">
                <h3 class="text-2xl font-semibold text-gray-800 mb-6">Ikuti Media Sosial Kami</h3>
                <div class="flex justify-center space-x-6">
                    <a href="#" class="w-12 h-12 bg-blue-600 text-white rounded-full flex items-center justify-center hover:bg-blue-700 transition-all duration-300 shadow-lg hover:shadow-xl transform hover:scale-110">
                        <i class="fab fa-facebook-f"></i>
                    </a>
                    <a href="#" class="w-12 h-12 bg-pink-600 text-white rounded-full flex items-center justify-center hover:bg-pink-700 transition-all duration-300 shadow-lg hover:shadow-xl transform hover:scale-110">
                        <i class="fab fa-instagram"></i>
                    </a>
                    <a href="#" class="w-12 h-12 bg-green-600 text-white rounded-full flex items-center justify-center hover:bg-green-700 transition-all duration-300 shadow-lg hover:shadow-xl transform hover:scale-110">
                        <i class="fab fa-whatsapp"></i>
                    </a>
                    <a href="#" class="w-12 h-12 bg-blue-400 text-white rounded-full flex items-center justify-center hover:bg-blue-500 transition-all duration-300 shadow-lg hover:shadow-xl transform hover:scale-110">
                        <i class="fab fa-twitter"></i>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-gray-800 text-white py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <div class="col-span-2">
                    <h3 class="text-2xl font-bold mb-4">
                        <i class="fas fa-utensils text-orange-500 mr-2"></i>
                        Raudhah Resto
                    </h3>
                    <p class="text-gray-300 mb-4">
                        Menghadirkan cita rasa autentik Indonesia dengan pelayanan terbaik. 
                        Tempat yang sempurna untuk menikmati makanan lezat bersama orang terkasih.
                    </p>
                    <div class="flex space-x-4">
                        <a href="#" class="text-gray-300 hover:text-orange-500 transition-colors">
                            <i class="fab fa-facebook-f text-xl"></i>
                        </a>
                        <a href="#" class="text-gray-300 hover:text-orange-500 transition-colors">
                            <i class="fab fa-instagram text-xl"></i>
                        </a>
                        <a href="#" class="text-gray-300 hover:text-orange-500 transition-colors">
                            <i class="fab fa-whatsapp text-xl"></i>
                        </a>
                    </div>
                </div>
                
                <div>
                    <h4 class="text-lg font-semibold mb-4">Menu Unggulan</h4>
                    <ul class="space-y-2 text-gray-300">
                        <li><a href="#menu" class="hover:text-orange-500 transition-colors">{{ $menuData['rendang']['name'] }}</a></li>
                        <li><a href="#menu" class="hover:text-orange-500 transition-colors">{{ $menuData['ikan_bakar']['name'] }}</a></li>
                        <li><a href="#menu" class="hover:text-orange-500 transition-colors">{{ $menuData['es_campur']['name'] }}</a></li>
                    </ul>
                </div>
                
                <div>
                    <h4 class="text-lg font-semibold mb-4">Kontak</h4>
                    <ul class="space-y-2 text-gray-300">
                        <li class="flex items-center">
                            <i class="fas fa-map-marker-alt mr-2 text-orange-500"></i>
                            Jl. Contoh No. 123, Jakarta
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-phone mr-2 text-orange-500"></i>
                            +62 812 7994 8618
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-envelope mr-2 text-orange-500"></i>
                            info@raudhahresto.com
                        </li>
                    </ul>
                </div>
            </div>
            
            <div class="border-t border-gray-700 mt-8 pt-8 text-center text-gray-300">
                <p>&copy; 2026 Raudhah Resto. Semua hak cipta dilindungi.</p>
            </div>
        </div>
    </footer>

    <!-- Scroll to top button -->
    <button id="scrollToTop" class="fixed bottom-8 right-8 bg-orange-500 hover:bg-orange-600 text-white w-12 h-12 rounded-full shadow-lg transition-all transform hover:scale-110 opacity-0 invisible">
        <i class="fas fa-chevron-up"></i>
    </button>

    <script>
        // Loading Screen Management
        document.addEventListener('DOMContentLoaded', function() {
            const loadingScreen = document.getElementById('loadingScreen');
            const body = document.body;
            
            // Force scroll to top immediately
            window.scrollTo(0, 0);
            document.documentElement.scrollTop = 0;
            document.body.scrollTop = 0;
            
            // Hide loading screen as soon as DOM is ready
            setTimeout(() => {
                loadingScreen.classList.add('hidden');
                body.classList.remove('loading'); // Allow scrolling again
                
                // Ensure we're at top after loading screen disappears
                setTimeout(() => {
                    window.scrollTo(0, 0);
                    document.documentElement.scrollTop = 0;
                    document.body.scrollTop = 0;
                    initializeAnimations();
                }, 100);
            }, 300); // Very minimal delay just for smooth transition
        });
        
        // Additional scroll reset on page load
        window.addEventListener('load', function() {
            window.scrollTo(0, 0);
            document.documentElement.scrollTop = 0;
            document.body.scrollTop = 0;
        });
        
        // Force scroll to top on page refresh
        if (performance.navigation.type === performance.navigation.TYPE_RELOAD) {
            window.scrollTo(0, 0);
            document.documentElement.scrollTop = 0;
            document.body.scrollTop = 0;
        }
        
        // Initialize animations
        function initializeAnimations() {
            // Typing animation for hero title
            const heroTitle = document.getElementById('heroTitle');
            const heroSubtitle = document.getElementById('heroSubtitle');
            const heroButtons = document.getElementById('heroButtons');
            
            // Add classes with delays
            setTimeout(() => {
                heroSubtitle.classList.add('slide-in-left');
            }, 500);
            
            setTimeout(() => {
                heroButtons.classList.add('bounce-in');
            }, 1000);
        }
        
        // Smooth scrolling for navigation links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });
        
        // Scroll to section function
        function scrollToSection(selector) {
            const target = document.querySelector(selector);
            if (target) {
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        }
        
        // Make functions global
        window.showMenuDetail = showMenuDetail;
        window.closeModal = closeModal;
        window.scrollToSection = scrollToSection;
        
        // Interactive menu detail modal
        function showMenuDetail(menuType) {
            // Use dynamic data from controller
            const menuData = @json($menuData);
            
            const menu = menuData[menuType];
            if (menu) {
                // Create modal
                const modal = document.createElement('div');
                modal.className = 'fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 p-4';
                
                // Get ingredients from menu data or use default
                const ingredients = menu.ingredients || getDefaultIngredients(menuType);
                const ingredientsList = ingredients.map(ingredient => 
                    '<span class="bg-orange-100 text-orange-800 px-2 py-1 rounded-full text-sm">' + ingredient + '</span>'
                ).join('');
                
                // Format price
                const formattedPrice = new Intl.NumberFormat('id-ID').format(menu.price);
                
                modal.innerHTML = 
                    '<div class="bg-white rounded-xl max-w-md w-full p-6 transform transition-all duration-300 scale-95 opacity-0" id="modalContent">' +
                        '<div class="flex justify-between items-center mb-4">' +
                            '<h3 class="text-xl font-bold text-gray-800">' + menu.name + '</h3>' +
                            '<button onclick="closeModal()" class="text-gray-500 hover:text-gray-700 text-2xl">&times;</button>' +
                        '</div>' +
                        '<p class="text-gray-600 mb-4">' + menu.description + '</p>' +
                        '<div class="mb-4">' +
                            '<h4 class="font-semibold text-gray-800 mb-2">Bahan Utama:</h4>' +
                            '<div class="flex flex-wrap gap-2">' + ingredientsList + '</div>' +
                        '</div>' +
                        '<div class="flex justify-between items-center">' +
                            '<span class="text-2xl font-bold text-orange-500">Rp ' + formattedPrice + '</span>' +
                            '<span class="' + menu.status_color + ' px-3 py-1 rounded-full text-sm font-medium">' + menu.status_text + '</span>' +
                        '</div>' +
                    '</div>';
                
                document.body.appendChild(modal);
                
                // Animate modal in
                setTimeout(function() {
                    const modalContent = document.getElementById('modalContent');
                    if (modalContent) {
                        modalContent.classList.remove('scale-95', 'opacity-0');
                        modalContent.classList.add('scale-100', 'opacity-100');
                    }
                }, 10);
                
                // Close on backdrop click
                modal.addEventListener('click', function(e) {
                    if (e.target === modal) {
                        closeModal();
                    }
                });
            }
        }
        
        // Close modal function
        function closeModal() {
            const modal = document.querySelector('.fixed.inset-0.bg-black');
            if (modal) {
                const modalContent = modal.querySelector('#modalContent');
                if (modalContent) {
                    modalContent.classList.add('scale-95', 'opacity-0');
                    modalContent.classList.remove('scale-100', 'opacity-100');
                }
                
                setTimeout(function() {
                    if (modal.parentNode) {
                        modal.parentNode.removeChild(modal);
                    }
                }, 300);
            }
        }
        
        // Default ingredients for fallback
        function getDefaultIngredients(menuType) {
            const defaultIngredients = {
                rendang: ['Daging Sapi Premium', 'Santan Kelapa', 'Cabai Merah', 'Bawang Merah', 'Jahe', 'Lengkuas'],
                ikan_bakar: ['Ikan Kerapu Segar', 'Cabai Rawit', 'Bawang Merah', 'Serai', 'Daun Jeruk', 'Kelapa Parut'],
                es_campur: ['Buah Kelapa Muda', 'Agar-agar', 'Cincau Hitam', 'Susu Cair', 'Gula Pasir', 'Es Batu']
            };
            return defaultIngredients[menuType] || [];
        }
        
        // Navbar scroll effect
        window.addEventListener('scroll', () => {
            const navbar = document.getElementById('navbar');
            const scrollToTopBtn = document.getElementById('scrollToTop');
            
            if (window.scrollY > 100) {
                navbar.classList.add('bg-white/95');
                navbar.classList.remove('bg-white/90');
            } else {
                navbar.classList.add('bg-white/90');
                navbar.classList.remove('bg-white/95');
            }
            
            // Scroll to top button
            if (window.pageYOffset > 300) {
                scrollToTopBtn.classList.remove('opacity-0', 'invisible');
                scrollToTopBtn.classList.add('opacity-100', 'visible');
            } else {
                scrollToTopBtn.classList.add('opacity-0', 'invisible');
                scrollToTopBtn.classList.remove('opacity-100', 'visible');
            }
        });
        
        // Scroll to top button
        const scrollToTopBtn = document.getElementById('scrollToTop');
        scrollToTopBtn.addEventListener('click', () => {
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        });
        
        // Intersection Observer for animations
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('fade-in');
                    
                    // Add staggered animation for cards
                    const cards = entry.target.querySelectorAll('.feature-card, .menu-card');
                    cards.forEach((card, index) => {
                        setTimeout(() => {
                            card.classList.add('bounce-in');
                        }, index * 200);
                    });
                }
            });
        }, observerOptions);

        // Observe all sections
        document.querySelectorAll('section').forEach(section => {
            observer.observe(section);
        });
        
        // Add active state to navigation
        const navLinks = document.querySelectorAll('.nav-link');
        const sections = document.querySelectorAll('section');
        
        window.addEventListener('scroll', () => {
            let current = '';
            sections.forEach(section => {
                const sectionTop = section.offsetTop;
                const sectionHeight = section.clientHeight;
                if (scrollY >= (sectionTop - 200)) {
                    current = section.getAttribute('id');
                }
            });
            
            navLinks.forEach(link => {
                link.classList.remove('text-orange-500', 'bg-orange-50');
                if (link.getAttribute('href') === `#${current}`) {
                    link.classList.add('text-orange-500', 'bg-orange-50');
                }
            });
        });
    </script>
</body>
</html>