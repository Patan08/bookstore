@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-50 py-10 px-4 md:px-8">

    {{-- Tombol Back --}}
    <div class="max-w-6xl mx-auto mb-4 ">
        <a href="{{ url()->previous() }}" 
           class="inline-flex items-center gap-2 text-gray-600 hover:text-gray-800 transition text-sm font-medium">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
                <path fill-rule="evenodd" d="M10 18a1 1 0 01-.707-.293l-7-7a1 1 0 010-1.414l7-7A1 1 0 1111.414 3.707L5.121 10l6.293 6.293A1 1 0 0110 18z" clip-rule="evenodd" />
            </svg>
            Back
        </a>
    </div>

    {{-- Container utama --}}
    <div class="max-w-6xl mx-auto bg-white rounded-2xl shadow-lg overflow-hidden p-6 md:p-10">

        <div class="grid grid-cols-1 md:grid-cols-3 gap-10">

            {{-- Cover Buku --}}
            <div class="flex justify-center">
                <img src="{{ asset('images/'.$book->cover_image) }}" 
                     alt="{{ $book->title }}" 
                     class="w-full max-w-sm object-cover rounded-xl shadow-md border">
            </div>

            {{-- Detail Buku --}}
            <div class="md:col-span-2 flex flex-col justify-between">
                
                {{-- Info Buku --}}
                <div>
                    <h1 class="text-3xl font-bold text-gray-900 mb-2">{{ $book->title }}</h1>

                    <p class="text-gray-600 mb-3 text-sm">
                        By <span class="font-semibold text-gray-800">{{ $book->author }}</span>
                    </p>

                    <div class="flex flex-wrap gap-4 text-sm text-gray-600 mb-4">
                        <p>
                            <span class="font-semibold">Category:</span>
                            {{ $book->category->name ?? 'Uncategorized' }}
                        </p>
                        <p>
                            <span class="font-semibold">Stock:</span>
                            {{ $book->stock }}
                        </p>
                    </div>

                    <p class="text-blue-600 font-bold text-3xl mb-6">
                        ${{ number_format($book->price, 2) }}
                    </p>

                    {{-- Deskripsi --}}
                    <div class="border-t pt-5">
                        <h2 class="text-lg font-semibold mb-2 text-gray-800">Description</h2>
                        <p class="text-gray-700 leading-relaxed">
                            {{ $book->description }}
                        </p>
                    </div>
                </div>

                {{-- Tombol --}}
                <div class="mt-6 grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <form action="{{ route('user.cart.add') }}" method="POST">
                        @csrf
                        <input type="hidden" name="book_id" value="{{ $book->id }}">
                        <button type="submit" 
                                class="w-full bg-blue-600 text-white py-3 rounded-lg font-semibold text-sm hover:bg-blue-700 transition shadow-md">
                            🛒 Add to Cart
                        </button>
                    </form>
         @php
    $inWishlist = in_array($book->id, $wishlistIds);
@endphp

@if($inWishlist)
    {{-- Jika sudah ada di wishlist, tombol Remove --}}
    @php
        $wishlistItem = auth()->user()->wishlists()->where('book_id', $book->id)->first();
    @endphp
    <form action="{{ route('user.wishlist.destroy', $wishlistItem->id) }}" method="POST">
        @csrf
        @method('DELETE')
        <button type="submit" 
                class="w-full bg-red-500 text-white py-3 rounded-lg font-semibold text-sm flex items-center justify-center gap-2 hover:bg-red-600 transition shadow-md">
            ❌ Remove from Wishlist
        </button>
    </form>
@else
    {{-- Jika belum ada di wishlist --}}
    <form action="{{ route('user.wishlist.store', $book->id) }}" method="POST">
        @csrf
        <button type="submit" 
                class="w-full bg-gray-200 text-gray-700 py-3 rounded-lg font-semibold text-sm flex items-center justify-center gap-2 hover:bg-gray-300 transition shadow-md">
            ❤️ Add to Wishlist
        </button>
    </form>
@endif


</form>

                </div>

            </div>
        </div>
    </div>

    {{-- Rekomendasi Buku --}}
    <div class="max-w-6xl mx-auto mt-12">
        <h2 class="text-xl font-semibold mb-4 text-gray-800">You may also like</h2>

        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-5 gap-5">
            @foreach($relatedBooks as $related)
            <div class="bg-white rounded-xl shadow hover:shadow-lg transition cursor-pointer overflow-hidden"
                 onclick="window.location='{{ route('user.books.show', $related->id) }}'">

                <img src="{{ asset('images/'.$related->cover_image) }}" 
                     class="w-full h-[220px] object-cover" 
                     alt="{{ $related->title }}">

                <div class="p-3 text-center">
                    <h3 class="text-sm font-semibold truncate">{{ $related->title }}</h3>
                    <p class="text-xs text-gray-500 truncate">{{ $related->author }}</p>
                </div>

            </div>
            @endforeach
        </div>
    </div>

</div>
@endsection
