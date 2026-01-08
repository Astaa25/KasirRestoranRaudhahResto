@extends('admin.layouts.app')

@section('header', 'Laporan')
@section('subtitle', 'Kelola laporan transaksi dan penjualan')

@section('content')

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
    {{-- Laporan Harian --}}
    <div class="bg-white rounded-lg shadow-sm p-6 hover:shadow-md transition-shadow">
        <div class="text-center">
            <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-calendar-day text-2xl text-blue-600"></i>
            </div>
            <h3 class="text-lg font-semibold text-gray-900 mb-2">Laporan Harian</h3>
            <p class="text-gray-600 text-sm mb-4">Laporan transaksi per hari</p>
            <a href="{{ route('admin.laporan.harian') }}" class="inline-flex items-center px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-lg hover:bg-blue-700 transition-colors">
                <i class="fas fa-eye mr-2"></i>
                Lihat Laporan
            </a>
        </div>
    </div>

    {{-- Laporan Mingguan --}}
    <div class="bg-white rounded-lg shadow-sm p-6 hover:shadow-md transition-shadow">
        <div class="text-center">
            <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-calendar-week text-2xl text-green-600"></i>
            </div>
            <h3 class="text-lg font-semibold text-gray-900 mb-2">Laporan Mingguan</h3>
            <p class="text-gray-600 text-sm mb-4">Laporan transaksi per minggu</p>
            <a href="{{ route('admin.laporan.mingguan') }}" class="inline-flex items-center px-4 py-2 bg-green-600 text-white text-sm font-medium rounded-lg hover:bg-green-700 transition-colors">
                <i class="fas fa-eye mr-2"></i>
                Lihat Laporan
            </a>
        </div>
    </div>

    {{-- Laporan Bulanan --}}
    <div class="bg-white rounded-lg shadow-sm p-6 hover:shadow-md transition-shadow">
        <div class="text-center">
            <div class="w-16 h-16 bg-purple-100 rounded-full flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-calendar-alt text-2xl text-purple-600"></i>
            </div>
            <h3 class="text-lg font-semibold text-gray-900 mb-2">Laporan Bulanan</h3>
            <p class="text-gray-600 text-sm mb-4">Laporan transaksi per bulan</p>
            <a href="{{ route('admin.laporan.bulanan') }}" class="inline-flex items-center px-4 py-2 bg-purple-600 text-white text-sm font-medium rounded-lg hover:bg-purple-700 transition-colors">
                <i class="fas fa-eye mr-2"></i>
                Lihat Laporan
            </a>
        </div>
    </div>

    {{-- Laporan Tahunan --}}
    <div class="bg-white rounded-lg shadow-sm p-6 hover:shadow-md transition-shadow">
        <div class="text-center">
            <div class="w-16 h-16 bg-orange-100 rounded-full flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-calendar text-2xl text-orange-600"></i>
            </div>
            <h3 class="text-lg font-semibold text-gray-900 mb-2">Laporan Tahunan</h3>
            <p class="text-gray-600 text-sm mb-4">Laporan transaksi per tahun</p>
            <a href="{{ route('admin.laporan.tahunan') }}" class="inline-flex items-center px-4 py-2 bg-orange-600 text-white text-sm font-medium rounded-lg hover:bg-orange-700 transition-colors">
                <i class="fas fa-eye mr-2"></i>
                Lihat Laporan
            </a>
        </div>
    </div>
</div>

@endsection