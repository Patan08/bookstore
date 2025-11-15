@extends('layouts.app')

@section('content')
<div class="min-h-screen py-20 px-4 md:px-8 bg-gray-50">

    <h1 class="text-2xl font-bold mb-6">My Wishlist</h1>

    @if(session('success'))
        <div class="mb-4 p-3 bg-green-100 text-green-800 rounded shadow">
            {{ session('success') }}
        </div>
    @endif

    @if($wishlist->isEmpty())
        <p class="text-gray-600">Belum ada buku di wishlist.</p>
    @else
        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-6">
            @foreach($wishlist as $item)
                @php
                    $book = $item->book;
                @endphp
                <div class="bg-white rounded-xl shadow hover:shadow-lg transition overflow-hidden relative">

                    {{-- Cover --}}
                    <a href="{{ route('user.books.show', $book->id) }}" class="block">
                        <img src="{{ asset('images/'.$book->cover_image) }}" 
                             class="w-full h-[220px] object-cover object-center transition-transform duration-300 hover:scale-105"
                             alt="{{ $book->title }}">
                    </a>

                    {{-- Info --}}
                    <div class="p-3">
                        <div class="flex justify-between items-start mb-2">
                            <div class="text-left">
                                <h3 class="text-sm font-semibold truncate">{{ $book->title }}</h3>
                                <p class="text-xs text-gray-500 truncate">{{ $book->author }}</p>
                            </div>

                            {{-- Remove wishlist icon --}}
                            <form action="{{ route('user.wishlist.destroy', $item->id) }}" method="POST" class="ml-2 flex-shrink-0">
                                @csrf
                                @method('DELETE')
                                <button type="submit" 
                                        class="text-red-500 text-xl hover:scale-110 transition">
                                    ❤️
                                </button>
                            </form>
                        </div>

                        {{-- Price + Add to Cart --}}
                        <div>
                            <p class="text-blue-600 font-bold text-sm mb-1">${{ number_format($book->price, 2) }}</p>
                            <form action="{{ route('user.cart.add') }}" method="POST">
                                @csrf
                                <input type="hidden" name="book_id" value="{{ $book->id }}">
                                <button type="submit" 
                                        class="w-full bg-gradient-to-r from-blue-500 to-blue-600 text-white py-2 rounded-lg hover:from-blue-600 hover:to-blue-700 transition font-semibold shadow-md">
                                    Add to Cart
                                </button>
                            </form>
                        </div>
                    </div>

                </div>
            @endforeach
        </div>

        {{-- Pagination --}}
        <div class="mt-6">
            {{ $wishlist->links() }}
        </div>
    @endif

</div>
@endsection
