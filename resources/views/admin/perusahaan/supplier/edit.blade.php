@extends('admin.layouts.app')

@section('title', 'Edit Supplier')
@section('header', 'Edit Supplier')

@section('content')
<h1 class="text-2xl font-semibold mb-6">Edit Supplier</h1>

<form action="{{ route('admin.perusahaan.supplier.update', $supplier->id_supplier) }}" method="POST">
    @csrf

    <div class="mb-4">
        <label>Nama Supplier</label>
        <input type="text" name="nama_supplier"
               value="{{ $supplier->nama_supplier }}"
               class="w-full border p-2 rounded" required>
    </div>

    <div class="mb-4">
        <label>Email</label>
        <input type="email" name="email"
               value="{{ $supplier->email }}"
               class="w-full border p-2 rounded" required>
    </div>

    <div class="mb-4">
        <label>No Telepon</label>
        <input type="text" name="no_telepon"
               value="{{ $supplier->no_telepon }}"
               class="w-full border p-2 rounded" required>
    </div>

    <div class="mb-4">
        <label>Alamat</label>
        <textarea name="alamat" class="w-full border p-2 rounded" required>{{ $supplier->alamat }}</textarea>
    </div>

    <button class="bg-blue-600 text-white px-4 py-2 rounded">Update</button>
    <a href="{{ route('admin.perusahaan.supplier.index') }}" class="ml-2 text-gray-600">Batal</a>
</form>
@endsection