@extends('kasir.layouts.app')

@section('header', 'Dine In')
@section('subtitle', 'Double click nomor meja untuk memulai atau melanjutkan transaksi')

@section('content')

{{-- Welcome Animation Overlay --}}
<div id="welcomeOverlay" class="fixed inset-0 z-[60] flex items-center justify-center {{ session('show_welcome_animation') ? '' : 'hidden' }}" style="background: linear-gradient(120deg, #FFB38A 0%, #FF8C42 30%, #FF6F1E 55%, #FFB347 85%); background-size: 400% 400%; animation: gradientWave 2.5s ease-in-out infinite;">
    <div class="text-center text-white">
        <div class="mb-8">
            <i class="fas fa-cash-register text-6xl mb-4 animate-bounce"></i>
            <h1 class="text-4xl font-bold mb-2">Selamat Datang, {{ auth()->user()->nama }}!</h1>
            <p class="text-xl opacity-90">Kasir Dashboard Raudhah Resto</p>
        </div>
        <div class="flex items-center justify-center space-x-2">
            <div class="w-3 h-3 bg-white rounded-full animate-pulse"></div>
            <div class="w-3 h-3 bg-white rounded-full animate-pulse" style="animation-delay: 0.2s;"></div>
            <div class="w-3 h-3 bg-white rounded-full animate-pulse" style="animation-delay: 0.4s;"></div>
        </div>
        <p class="mt-4 text-sm opacity-75">Memuat dashboard...</p>
    </div>
</div>

<div class="grid grid-cols-5 gap-4 dashboard-content" style="{{ session('show_welcome_animation') ? 'opacity: 0; transform: translateY(20px);' : 'opacity: 1; transform: translateY(0);' }}">
    @foreach($mejas as $meja)
        <div class="meja-card group relative bg-white rounded-xl shadow-lg hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1 p-6 text-center cursor-pointer min-h-[160px] flex flex-col justify-between
                    {{ $meja['status'] == 'kosong' ? 'border-2 border-orange-200 hover:border-orange-400' : 'border-2 border-red-400 hover:border-red-600' }}"
             data-meja="{{ $meja['nomor'] }}"
             ondblclick="pilihMeja('{{ $meja['nomor'] }}')">
            
            {{-- Status Indicator --}}
            <div class="absolute top-3 right-3">
                <div class="w-3 h-3 rounded-full {{ $meja['status'] == 'kosong' ? 'bg-orange-400' : 'bg-red-600' }}"></div>
            </div>
            
            {{-- Content Container --}}
            <div class="flex flex-col items-center justify-center flex-1">
                {{-- Meja Icon --}}
                <div class="mb-4">
                    <div class="w-16 h-16 mx-auto rounded-full flex items-center justify-center
                                {{ $meja['status'] == 'kosong' ? 'bg-orange-100 text-orange-600' : 'bg-red-100 text-red-700' }}
                                group-hover:scale-110 transition-transform duration-300">
                        <i class="fas fa-utensils text-2xl"></i>
                    </div>
                </div>
                
                {{-- Nomor Meja --}}
                <h3 class="text-xl font-bold text-gray-800 mb-2">Meja {{ $meja['nomor'] }}</h3>
                
                {{-- Status & Bill Info --}}
                <div class="min-h-[40px] flex flex-col justify-center">
                    @if($meja['status'] == 'kosong')
                        <p class="text-sm font-medium text-orange-600">Tersedia</p>
                    @else
                        <p class="text-sm font-medium text-red-700 mb-1">Terisi</p>
                        <p class="text-xs text-gray-500">Bill: Rp {{ number_format($meja['total_bill'], 0, ',', '.') }}</p>
                    @endif
                </div>
            </div>
            
            {{-- Hover Effect --}}
            <div class="absolute inset-0 bg-gradient-to-t from-black/5 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 rounded-xl"></div>
        </div>
    @endforeach
</div>

{{-- Legend --}}
<div class="mt-8 flex justify-center space-x-8 dashboard-content" style="{{ session('show_welcome_animation') ? 'opacity: 0; transform: translateY(20px);' : 'opacity: 1; transform: translateY(0);' }}">
    <div class="flex items-center">
        <div class="w-4 h-4 bg-orange-400 rounded-full mr-2"></div>
        <span class="text-sm text-gray-600">Meja Tersedia</span>
    </div>
    <div class="flex items-center">
        <div class="w-4 h-4 bg-red-600 rounded-full mr-2"></div>
        <span class="text-sm text-gray-600">Meja Terisi</span>
    </div>
</div>

@endsection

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
                
                // After welcome animation, animate individual meja cards
                setTimeout(() => {
                    const mejas = document.querySelectorAll('.meja-card');
                    mejas.forEach((meja, index) => {
                        setTimeout(() => {
                            meja.style.transform = 'translateY(0) scale(1)';
                            meja.style.opacity = '1';
                        }, index * 50);
                    });
                }, 500);
            }, 500);
        }, 2500);
    }
    
    // Add click feedback for meja cards
    setTimeout(() => {
        document.querySelectorAll('.meja-card').forEach(card => {
            card.addEventListener('click', function() {
                this.style.transform = 'scale(0.95)';
                setTimeout(() => {
                    this.style.transform = '';
                }, 150);
            });
        });
    }, showAnimation ? 3000 : 100); // Different timeout based on animation
});

function pilihMeja(nomor) {
    window.location.href = `/kasir/meja/${nomor}`;
}
</script>
@endpush

@push('styles')
<style>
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