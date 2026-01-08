@extends('kasir.layouts.app')

@section('header', 'Takeaway')
@section('subtitle', 'Double click nomor takeaway untuk memulai atau melanjutkan transaksi')

@section('content')

<div class="grid grid-cols-5 gap-4">
    @foreach($takeaways as $takeaway)
        <div class="takeaway-card group relative bg-white rounded-xl shadow-lg hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1 p-6 text-center cursor-pointer min-h-[160px] flex flex-col justify-between
                    {{ $takeaway['status'] == 'kosong' ? 'border-2 border-orange-200 hover:border-orange-400' : 'border-2 border-red-400 hover:border-red-600' }}"
             data-takeaway="{{ $takeaway['nomor'] }}"
             ondblclick="pilihTakeaway('{{ $takeaway['display_number'] }}')">
            
            {{-- Status Indicator --}}
            <div class="absolute top-3 right-3">
                <div class="w-3 h-3 rounded-full {{ $takeaway['status'] == 'kosong' ? 'bg-orange-400' : 'bg-red-600' }}"></div>
            </div>
            
            {{-- Content Container --}}
            <div class="flex flex-col items-center justify-center flex-1">
                {{-- Takeaway Icon --}}
                <div class="mb-4">
                    <div class="w-16 h-16 mx-auto rounded-full flex items-center justify-center
                                {{ $takeaway['status'] == 'kosong' ? 'bg-orange-100 text-orange-600' : 'bg-red-100 text-red-700' }}
                                group-hover:scale-110 transition-transform duration-300">
                        <i class="fas fa-shopping-bag text-2xl"></i>
                    </div>
                </div>
                
                {{-- Nomor Takeaway --}}
                <h3 class="text-xl font-bold text-gray-800 mb-2">Takeaway {{ $takeaway['display_number'] }}</h3>
                
                {{-- Status & Bill Info --}}
                <div class="min-h-[40px] flex flex-col justify-center">
                    @if($takeaway['status'] == 'kosong')
                        <p class="text-sm font-medium text-orange-600">Tersedia</p>
                    @else
                        <p class="text-sm font-medium text-red-700 mb-1">Terisi</p>
                        <p class="text-xs text-gray-500">Bill: Rp {{ number_format($takeaway['total_bill'], 0, ',', '.') }}</p>
                    @endif
                </div>
            </div>
            
            {{-- Hover Effect --}}
            <div class="absolute inset-0 bg-gradient-to-t from-black/5 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 rounded-xl"></div>
        </div>
    @endforeach
</div>

{{-- Legend --}}
<div class="mt-8 flex justify-center space-x-8">
    <div class="flex items-center">
        <div class="w-4 h-4 bg-orange-400 rounded-full mr-2"></div>
        <span class="text-sm text-gray-600">Takeaway Tersedia</span>
    </div>
    <div class="flex items-center">
        <div class="w-4 h-4 bg-red-600 rounded-full mr-2"></div>
        <span class="text-sm text-gray-600">Takeaway Terisi</span>
    </div>
</div>

@endsection

@push('scripts')
<script>
function pilihTakeaway(nomor) {
    window.location.href = `/kasir/takeaway/${nomor}`;
}

// Add animation on page load
document.addEventListener('DOMContentLoaded', function() {
    const takeaways = document.querySelectorAll('.takeaway-card');
    takeaways.forEach((takeaway, index) => {
        setTimeout(() => {
            takeaway.style.opacity = '0';
            takeaway.style.transform = 'translateY(20px)';
            takeaway.style.transition = 'all 0.5s ease';
            
            setTimeout(() => {
                takeaway.style.opacity = '1';
                takeaway.style.transform = 'translateY(0)';
            }, 50);
        }, index * 30);
    });
});

// Add click feedback
document.querySelectorAll('.takeaway-card').forEach(card => {
    card.addEventListener('click', function() {
        this.style.transform = 'scale(0.95)';
        setTimeout(() => {
            this.style.transform = '';
        }, 150);
    });
});
</script>
@endpush