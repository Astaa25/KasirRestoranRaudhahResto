@extends('admin.layouts.app')

@section('title', 'Edit Karyawan')
@section('header', 'Edit Karyawan')

@section('content')
<h1 class="text-2xl font-semibold mb-6">Edit Karyawan</h1>

@if($errors->any())
    <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
        <ul>
            @foreach($errors->all() as $error)
                <li>- {{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('admin.perusahaan.karyawan.update', $karyawan->id_karyawan) }}" method="POST">
    @csrf

    <div class="mb-4">
        <label class="block mb-1">Nama</label>
        <input type="text" name="nama"
               value="{{ old('nama', $karyawan->nama) }}"
               class="w-full border p-2 rounded" required>
    </div>

    <div class="mb-4">
        <label class="block mb-1">Username</label>
        <input type="text" name="username"
               value="{{ old('username', $karyawan->username) }}"
               class="w-full border p-2 rounded" required>
    </div>

    <div class="mb-4">
        <label class="block mb-1">Password (kosongkan jika tidak ingin diubah)</label>
        <input type="password" name="password"
               class="w-full border p-2 rounded">
    </div>

    <div class="mb-4">
        <label class="block mb-1">Konfirmasi Password (kosongkan jika tidak ingin diubah)</label>
        <input type="password" name="password_confirmation"
               class="w-full border p-2 rounded"
               placeholder="Konfirmasi Password...">
    </div>

    <div class="mb-4">
        <label class="block mb-1">Role</label>
        <select name="role" class="w-full border p-2 rounded" required>
            <option value="Admin" {{ old('role', $karyawan->role) == 'Admin' ? 'selected' : '' }}>Admin</option>
            <option value="Kasir" {{ old('role', $karyawan->role) == 'Kasir' ? 'selected' : '' }}>Kasir</option>
        </select>
    </div>

    <button class="bg-blue-600 text-white px-4 py-2 rounded">Update</button>
    <a href="{{ route('admin.perusahaan.karyawan.index') }}"
       class="ml-2 text-gray-600">Batal</a>
</form>
@endsection