@extends('layouts.app')

@section('content')
<div class="container mx-auto p-6">
    <h1 class="text-2xl font-bold mb-6">Tambah Buku</h1>

    <form action="{{ route('admin.books.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        {{-- Form fields sama seperti sebelumnya --}}
        <div class="mb-4">
            <label class="block mb-1">Kategori</label>
            <select name="category_id" class="w-full border rounded px-3 py-2">
                @foreach($categories as $category)
                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                @endforeach
            </select>
        </div>

        {{-- Judul, Author, Harga, Stok, Deskripsi --}}
        <div class="mb-4">
            <label class="block mb-1">Judul</label>
            <input type="text" name="title" class="w-full border rounded px-3 py-2">
        </div>
        <div class="mb-4">
            <label class="block mb-1">Author</label>
            <input type="text" name="author" class="w-full border rounded px-3 py-2">
        </div>
        <div class="mb-4">
            <label class="block mb-1">Harga</label>
            <input type="number" name="price" class="w-full border rounded px-3 py-2">
        </div>
        <div class="mb-4">
            <label class="block mb-1">Stok</label>
            <input type="number" name="stock" class="w-full border rounded px-3 py-2">
        </div>
        <div class="mb-4">
            <label class="block mb-1">Deskripsi</label>
            <textarea name="description" class="w-full border rounded px-3 py-2"></textarea>
        </div>

        {{-- Cover Image --}}
        <div class="mb-4">
            <label class="block mb-1">Cover Image</label>
            <input type="file" name="cover_image" class="w-full" id="coverInput">
            <img src="#" alt="preview" class="w-32 mt-2 hidden" id="coverPreview">
        </div>

        {{-- Promo --}}
        <div class="mb-4">
            <label class="inline-flex items-center">
                <input type="checkbox" name="is_promo" class="form-checkbox" value="1">
                <span class="ml-2">Promo</span>
            </label>
        </div>

        <button type="submit" class="bg-indigo-500 text-white px-4 py-2 rounded">Simpan</button>
    </form>
</div>

<script>
    const coverInput = document.getElementById('coverInput');
    const coverPreview = document.getElementById('coverPreview');

    coverInput.addEventListener('change', function(){
        const [file] = this.files;
        if(file){
            coverPreview.src = URL.createObjectURL(file);
            coverPreview.classList.remove('hidden');
        }
    });
</script>
@endsection
