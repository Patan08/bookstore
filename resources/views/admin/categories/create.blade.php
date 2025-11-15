@extends('layouts.app')

@section('content')
<div class="container mx-auto p-6">
    <h1 class="text-2xl font-bold mb-6">Tambah Kategori</h1>

    <form action="{{ route('admin.categories.store') }}" method="POST">
        @csrf
        <div class="mb-4">
            <label class="block mb-1">Nama Kategori</label>
            <input type="text" name="name" class="w-full border rounded px-3 py-2" required>
        </div>
        <button type="submit" class="bg-indigo-500 text-white px-4 py-2 rounded">Simpan</button>
    </form>
</div>
@endsection
