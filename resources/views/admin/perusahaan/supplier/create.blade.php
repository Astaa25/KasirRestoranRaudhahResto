@extends('admin.layouts.app')

@section('title', 'Tambah Supplier')
@section('header', 'Tambah Supplier')

@section('content')
<h1 class="text-2xl font-semibold mb-6">Tambah Supplier</h1>

<form action="{{ route('admin.perusahaan.supplier.store') }}" method="POST">
    @csrf

    <div class="mb-4">
        <label>Nama Supplier</label>
        <input type="text" name="nama_supplier" class="w-full border p-2 rounded" required>
    </div>

    <div class="mb-4">
        <label>Email</label>
        <input type="email" name="email" class="w-full border p-2 rounded" required>
    </div>

    <div class="mb-4">
        <label>No Telepon</label>
        <input type="text" name="no_telepon" class="w-full border p-2 rounded" required>
    </div>

    <div class="mb-4">
        <label>Alamat</label>
        <textarea name="alamat" class="w-full border p-2 rounded" required></textarea>
    </div>

    <button class="bg-blue-600 text-white px-4 py-2 rounded">Simpan</button>
    <a href="{{ route('admin.perusahaan.supplier.index') }}" class="ml-2 text-gray-600">Batal</a>
</form>
@endsection