@extends('admin.layouts.app')

@section('title', 'Edit Kategori')
@section('header', 'Edit Kategori')

@section('content')
<h1 class="text-2xl font-semibold mb-6">Edit Kategori</h1>

@if($errors->any())
    <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
        <ul>
            @foreach($errors->all() as $error)
                <li>- {{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('admin.menubahan.kategori.update', $kategori->id_kategori) }}"
      method="POST">
    @csrf

    <div class="mb-4">
        <label class="block mb-1">Nama Kategori</label>
        <input type="text" name="nama_kategori"
               value="{{ old('nama_kategori', $kategori->nama_kategori) }}"
               class="w-full border p-2 rounded"
               required>
    </div>

    <button class="bg-blue-600 text-white px-4 py-2 rounded">Update</button>
    <a href="{{ route('admin.menubahan.kategori.index') }}"
       class="ml-2 text-gray-600">Batal</a>
</form>
@endsection