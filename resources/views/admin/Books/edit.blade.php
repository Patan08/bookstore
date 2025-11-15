@extends('layouts.app')

@section('content')
<div class="container mx-auto p-6">
    <h1 class="text-2xl font-bold mb-6">Edit Buku</h1>

    <form action="{{ route('admin.books.update', $book) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        {{-- Form fields sama seperti create --}}
        <div class="mb-4">
            <label class="block mb-1">Kategori</label>
            <select name="category_id" class="w-full border rounded px-3 py-2">
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" {{ $book->category_id == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-4">
            <label class="block mb-1">Judul</label>
            <input type="text" name="title" value="{{ $book->title }}" class="w-full border rounded px-3 py-2">
        </div>
        <div class="mb-4">
            <label class="block mb-1">Author</label>
            <input type="text" name="author" value="{{ $book->author }}" class="w-full border rounded px-3 py-2">
        </div>
        <div class="mb-4">
            <label class="block mb-1">Harga</label>
            <input type="number" name="price" value="{{ $book->price }}" class="w-full border rounded px-3 py-2">
        </div>
        <div class="mb-4">
            <label class="block mb-1">Stok</label>
            <input type="number" name="stock" value="{{ $book->stock }}" class="w-full border rounded px-3 py-2">
        </div>
        <div class="mb-4">
            <label class="block mb-1">Deskripsi</label>
            <textarea name="description" class="w-full border rounded px-3 py-2">{{ $book->description }}</textarea>
        </div>

        {{-- Cover Image --}}
        <div class="mb-4">
            <label class="block mb-1">Cover Image</label>
            <input type="file" name="cover_image" class="w-full" id="coverInput">
            @if($book->cover_image)
                <img src="{{ asset($book->cover_image) }}" alt="cover" class="w-32 mt-2" id="coverPreview">
            @else
                <img src="#" alt="preview" class="w-32 mt-2 hidden" id="coverPreview">
            @endif
        </div>

        {{-- Promo --}}
        <div class="mb-4">
            <label class="inline-flex items-center">
                <input type="checkbox" name="is_promo" class="form-checkbox" value="1" {{ $book->is_promo ? 'checked' : '' }}>
                <span class="ml-2">Promo</span>
            </label>
        </div>

        <button type="submit" class="bg-indigo-500 text-white px-4 py-2 rounded">Update</button>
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
