<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Raudhah Resto</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* Hide scrollbar but keep functionality */
        html, body {
            scrollbar-width: none; /* Firefox */
            -ms-overflow-style: none; /* Internet Explorer 10+ */
            overflow-x: hidden; /* Prevent horizontal scroll */
        }
        html::-webkit-scrollbar, body::-webkit-scrollbar {
            display: none; /* WebKit */
        }
        
        .glass-effect {
            background: rgba(255, 255, 255, 0.25);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.18);
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.3);
        }
        
        /* Fix autocomplete white background */
        input:-webkit-autofill,
        input:-webkit-autofill:hover,
        input:-webkit-autofill:focus,
        input:-webkit-autofill:active {
            -webkit-box-shadow: 0 0 0 30px rgba(255, 255, 255, 0.2) inset !important;
            -webkit-text-fill-color: white !important;
            background-color: transparent !important;
            background-image: none !important;
        }
        
        /* Firefox autocomplete fix */
        input:-moz-autofill {
            background-color: rgba(255, 255, 255, 0.2) !important;
            color: white !important;
        }
        
        /* General autocomplete styling */
        input[type="text"]:focus,
        input[type="password"]:focus {
            background-color: rgba(255, 255, 255, 0.2) !important;
            color: white !important;
        }
        
        .floating-animation {
            animation: floating 3s ease-in-out infinite;
        }
        @keyframes floating {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
        }
        .slide-in {
            animation: slideIn 0.8s ease-out;
        }
        @keyframes slideIn {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>

<body class="min-h-screen flex items-center justify-center p-4 relative overflow-hidden">
    <!-- Background Image with Blur -->
    <div class="fixed inset-0 z-0">
        <div class="w-full h-full bg-cover bg-center bg-no-repeat filter blur-sm" 
             style="background-image: url('/images/restaurant-bg.jpg');"></div>
        <div class="absolute inset-0 bg-black bg-opacity-40"></div>
    </div>

    <div class="relative z-10 w-full max-w-md">
        <!-- Logo and Title -->
        <div class="text-center mb-8 slide-in">
            <div class="inline-flex items-center justify-center w-20 h-20 bg-white bg-opacity-20 rounded-full mb-4 floating-animation">
                <i class="fas fa-utensils text-3xl text-white"></i>
            </div>
            <h1 class="text-3xl font-bold text-white mb-2">Raudhah Resto</h1>
            <p class="text-white text-opacity-80">Sistem Manajemen Restoran</p>
        </div>

        <!-- Login Form -->
        <div class="glass-effect rounded-2xl p-8 shadow-2xl slide-in" style="animation-delay: 0.2s;">
            <div class="text-center mb-6">
                <h2 class="text-2xl font-bold text-white mb-2">Selamat Datang</h2>
                <p class="text-white text-opacity-70">Silakan masuk ke akun Anda</p>
            </div>

            @if (session('error'))
                <div class="bg-red-500 bg-opacity-20 border border-red-400 text-red-100 px-4 py-3 rounded-lg mb-6 flex items-center">
                    <i class="fas fa-exclamation-circle mr-2"></i>
                    {{ session('error') }}
                </div>
            @endif

            <form action="{{ route('login.process') }}" method="POST" class="space-y-6">
                @csrf

                <div class="space-y-2">
                    <label class="text-white text-sm font-medium flex items-center">
                        <i class="fas fa-user mr-2"></i>
                        Username
                    </label>
                    <div class="relative">
                        <input type="text" 
                               name="username" 
                               placeholder="Masukkan username Anda" 
                               required
                               autocomplete="username"
                               class="w-full px-4 py-3 bg-white bg-opacity-20 border border-white border-opacity-30 rounded-lg text-white placeholder-white placeholder-opacity-70 focus:outline-none focus:ring-2 focus:ring-white focus:ring-opacity-50 focus:border-transparent transition-all duration-300">
                        <div class="absolute inset-y-0 right-0 flex items-center pr-3">
                            <i class="fas fa-user text-white text-opacity-50"></i>
                        </div>
                    </div>
                </div>

                <div class="space-y-2">
                    <label class="text-white text-sm font-medium flex items-center">
                        <i class="fas fa-lock mr-2"></i>
                        Password
                    </label>
                    <div class="relative">
                        <input type="password" 
                               name="password" 
                               placeholder="Masukkan password Anda" 
                               required
                               id="password"
                               autocomplete="current-password"
                               class="w-full px-4 py-3 bg-white bg-opacity-20 border border-white border-opacity-30 rounded-lg text-white placeholder-white placeholder-opacity-70 focus:outline-none focus:ring-2 focus:ring-white focus:ring-opacity-50 focus:border-transparent transition-all duration-300">
                        <button type="button" 
                                onclick="togglePassword()"
                                class="absolute inset-y-0 right-0 flex items-center pr-3 text-white text-opacity-50 hover:text-opacity-80 transition-colors">
                            <i class="fas fa-eye" id="toggleIcon"></i>
                        </button>
                    </div>
                </div>

                <button type="submit" 
                        class="w-full bg-white bg-opacity-20 hover:bg-opacity-30 text-white font-semibold py-3 px-4 rounded-lg transition-all duration-300 transform hover:scale-105 focus:outline-none focus:ring-2 focus:ring-white focus:ring-opacity-50 flex items-center justify-center space-x-2">
                    <i class="fas fa-sign-in-alt"></i>
                    <span>Masuk</span>
                </button>
            </form>

            <!-- Additional Info -->
            <div class="mt-8 text-center">
                <div class="text-white text-opacity-60 text-sm">
                    <p>Sistem manajemen restoran terpercaya</p>
                </div>
            </div>
            
            <!-- Back to Home Link -->
            <div class="mt-6 text-center">
                <a href="{{ route('home') }}" class="inline-flex items-center text-white text-opacity-80 hover:text-opacity-100 text-sm font-medium transition-all duration-300 hover:scale-105 bg-white bg-opacity-10 hover:bg-opacity-20 px-4 py-2 rounded-lg border border-white border-opacity-20">
                    <i class="fas fa-arrow-left mr-2"></i>
                    Kembali ke Beranda
                </a>
            </div>
        </div>

        <!-- Footer -->
        <div class="text-center mt-8 text-white text-opacity-60 text-sm slide-in" style="animation-delay: 0.4s;">
            <p>&copy; 2026 Raudhah Resto. Semua hak dilindungi.</p>
        </div>
    </div>

    <script>
        function togglePassword() {
            const passwordInput = document.getElementById('password');
            const toggleIcon = document.getElementById('toggleIcon');
            
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                toggleIcon.classList.remove('fa-eye');
                toggleIcon.classList.add('fa-eye-slash');
            } else {
                passwordInput.type = 'password';
                toggleIcon.classList.remove('fa-eye-slash');
                toggleIcon.classList.add('fa-eye');
            }
        }

        // Add loading state to form submission
        document.querySelector('form').addEventListener('submit', function(e) {
            const button = this.querySelector('button[type="submit"]');
            button.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Memproses...';
            button.disabled = true;
        });
    </script>
</body>
</html>