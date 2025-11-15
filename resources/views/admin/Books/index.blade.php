@extends('layouts.app')

@section('content')
<div class="container mx-auto p-6">

    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold">Book List</h1>
        <a href="{{ route('admin.books.create') }}" class="bg-blue-500 text-white px-4 py-2 rounded">Add New Book</a>
    </div>

    {{-- Filter & Search --}}
    <form action="{{ route('admin.books.index') }}" method="GET" class="flex flex-wrap gap-2 mb-4 items-center">
        <input type="text" name="id" placeholder="Search by ID" value="{{ request('id') }}" class="border rounded px-3 py-2 w-32">
        <input type="text" name="search" placeholder="Search by title or author" value="{{ request('search') }}" class="border rounded px-3 py-2 flex-1">
        <select name="category_id" class="border rounded px-3 py-2">
            <option value="">All Categories</option>
            @foreach($categories as $cat)
                <option value="{{ $cat->id }}" {{ request('category_id')==$cat->id ? 'selected':'' }}>{{ $cat->name }}</option>
            @endforeach
        </select>
        <label class="inline-flex items-center">
            <input type="checkbox" name="is_promo" value="1" {{ request('is_promo') ? 'checked':'' }} class="form-checkbox">
            <span class="ml-2">Promo</span>
        </label>
        <button type="submit" class="bg-gray-500 text-white px-4 py-2 rounded">Filter</button>
    </form>

    <div class="overflow-x-auto bg-white rounded shadow">
        <table class="min-w-full divide-y divide-gray-200 text-center">
            <thead class="bg-gray-100">
                <tr>
                    <th class="px-4 py-2">ID</th>
                    <th class="px-4 py-2">Cover</th>
                    <th class="px-4 py-2">Title</th>
                    <th class="px-4 py-2">Author</th>
                    <th class="px-4 py-2">Category</th>
                    <th class="px-4 py-2">Price</th>
                    <th class="px-4 py-2">Stock</th>
                    <th class="px-4 py-2">Promo</th>
                    <th class="px-4 py-2">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @foreach($books as $book)
                <tr class="{{ $book->is_promo ? 'bg-yellow-50':'' }}">
                    <td class="px-4 py-2">{{ $book->id }}</td>
                    <td class="px-4 py-2">
                        @if($book->cover_image)
                            <img src="{{ asset('images/'.$book->cover_image) }}" alt="cover" class="w-16 h-auto mx-auto">
                        @endif
                    </td>
                    <td class="px-4 py-2">{{ $book->title }}</td>
                    <td class="px-4 py-2">{{ $book->author }}</td>
                    <td class="px-4 py-2">{{ $book->category->name }}</td>
                    <td class="px-4 py-2">${{ number_format($book->price,2) }}</td>
                    <td class="px-4 py-2">{{ $book->stock }}</td>
                    <td class="px-4 py-2">{{ $book->is_promo ? 'Yes' : '-' }}</td>
                    <td class="px-4 py-2 space-x-2">
                        <a href="{{ route('admin.books.edit', $book) }}" class="text-blue-500 hover:underline">Edit</a>
                        <form action="{{ route('admin.books.destroy', $book) }}" method="POST" class="inline-block">
                            @csrf
                            @method('DELETE')
                            <button type="submit" onclick="return confirm('Are you sure you want to delete this book?')" class="text-red-500 hover:underline">Delete</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $books->withQueryString()->links() }}
    </div>
</div>
@endsection
