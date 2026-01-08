@extends('admin.layouts.app')

@section('title', 'Tambah Kategori')
@section('header', 'Tambah Kategori')

@section('content')
<h1 class="text-2xl font-semibold mb-6">Tambah Kategori</h1>

@if($errors->any())
    <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
        <ul>
            @foreach($errors->all() as $error)
                <li>- {{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('admin.menubahan.kategori.store') }}" method="POST">
    @csrf

    <div class="mb-4">
        <label class="block mb-1">Nama Kategori</label>
        <input type="text" name="nama_kategori"
               class="w-full border p-2 rounded"
               value="{{ old('nama_kategori') }}"
               required>
    </div>

    <button class="bg-blue-600 text-white px-4 py-2 rounded">Simpan</button>
    <a href="{{ route('admin.menubahan.kategori.index') }}"
       class="ml-2 text-gray-600">Batal</a>
</form>
@endsection