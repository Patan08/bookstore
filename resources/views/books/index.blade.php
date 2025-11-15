
@extends('layouts.app')

@section('content')
<div class="px-4 py-6 pt-24">

    {{-- 🔍 Search Bar --}}
    <div class="flex justify-center mb-8">
        <form action="{{ route('user.books.index') }}" method="GET" class="w-full md:w-1/2 flex space-x-2">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari buku..." 
                   class="flex-1 border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400 focus:border-blue-400">
            @if(request()->has('filter'))
                <input type="hidden" name="filter" value="{{ request('filter') }}">
            @endif
            @if(request()->has('category'))
                <input type="hidden" name="category" value="{{ request('category') }}">
            @endif
            <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded-lg hover:bg-blue-600 transition">
                Search
            </button>
        </form>
    </div>

    {{-- 🌟 SECTION CARD PILIHAN --}}
    @if(!request()->hasAny(['filter','category']))
    <section id="filter-cards" class="mb-10 transition-all duration-500">
        <h2 class="text-xl font-semibold mb-4">Browse by Type</h2>
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
            <div onclick="window.location='{{ route('user.books.index', ['filter'=>'top-seller']) }}'" class="bg-gray-200 rounded-lg p-4 text-center cursor-pointer hover:bg-gray-300 transition font-medium text-gray-700">
                Top Seller
            </div>
            <div onclick="window.location='{{ route('user.books.index', ['filter'=>'new-release']) }}'" class="bg-gray-200 rounded-lg p-4 text-center cursor-pointer hover:bg-gray-300 transition font-medium text-gray-700">
                New Release
            </div>
            <div onclick="window.location='{{ route('user.books.index', ['filter'=>'promo']) }}'" class="bg-gray-200 rounded-lg p-4 text-center cursor-pointer hover:bg-gray-300 transition font-medium text-gray-700">
                Promo
            </div>
            <div onclick="showCategoryList()" class="bg-gray-200 rounded-lg p-4 text-center cursor-pointer hover:bg-gray-300 transition font-medium text-gray-700">
                Category
            </div>
        </div>
    </section>
    @endif

    {{-- 📚 SECTION DAFTAR BUKU --}}
    <section id="books-section" class="transition-all duration-300">

        {{-- Judul dan tombol back --}}
        <div class="flex justify-between items-center mb-4">
            <h2 id="books-title" class="text-xl font-semibold text-gray-800">
                @if(request()->has('filter'))
                    {{ ucwords(str_replace('-', ' ', request('filter'))) }}
                @elseif(request()->has('category'))
                    {{ $categories->where('id', request('category'))->first()->name ?? 'Category' }}
                @else
                    All Books
                @endif
            </h2>

            @if(request()->hasAny(['filter','category']))
            <a href="{{ route('user.books.index') }}" 
               class="bg-gray-200 hover:bg-gray-300 px-3 py-2 rounded text-sm transition shadow-sm">
                ← Back
            </a>
            @endif
        </div>

        {{-- List kategori (muncul hanya saat Category dipilih) --}}
        @if(request('filter') === 'category')
        <div id="category-list" 
             class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-4 mb-8 animate-fadeIn">
            @foreach($categories as $category)
            <div class="bg-gray-200 rounded-lg p-4 text-center cursor-pointer hover:bg-gray-300 transition font-medium text-gray-700"
                 onclick="window.location='{{ route('user.books.index', ['category'=>$category->id]) }}'">
                {{ $category->name }}
            </div>
            @endforeach
        </div>
        @endif

        {{-- Grid buku --}}
<div id="books-grid" class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-4 animate-fadeIn">
    @foreach($books as $book)
        @php
            $inWishlist = in_array($book->id, $wishlistIds);
            $wishlistItem = $inWishlist ? auth()->user()->wishlists()->where('book_id', $book->id)->first() : null;
        @endphp
        <div class="bg-white rounded-lg shadow-lg hover:shadow-2xl transition transform hover:scale-105 flex flex-col cursor-pointer h-[340px]">

            {{-- Cover --}}
            <div class="w-full h-[220px] overflow-hidden rounded-t-lg">
                <img src="{{ asset('images/'.$book->cover_image) }}" 
                     class="w-full h-full object-cover object-center" alt="{{ $book->title }}">
            </div>

            {{-- Info --}}
            <div class="flex-1 flex flex-col justify-between p-2">
                <div class="flex justify-between items-start mb-1">
                    {{-- Judul dan Author --}}
                    <div class="overflow-hidden">
                        <h3 class="text-sm font-semibold truncate">{{ $book->title }}</h3>
                        <p class="text-gray-500 text-xs truncate">{{ $book->author }}</p>
                    </div>

                    {{-- Wishlist Icon --}}
                    <div class="ml-2 flex-shrink-0">
                        @if($inWishlist)
                            <form action="{{ route('user.wishlist.destroy', $wishlistItem->id) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-500 text-xl hover:scale-110 transition">
                                    ❤️
                                </button>
                            </form>
                        @else
                            <form action="{{ route('user.wishlist.store', $book->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="text-gray-300 text-xl hover:text-red-500 hover:scale-110 transition">
                                    🤍
                                </button>
                            </form>
                        @endif
                    </div>
                </div>

                {{-- Harga + Add to Cart --}}
                <div class="mt-2">
                    <p class="text-blue-600 font-bold text-sm mb-1">${{ number_format($book->price, 2) }}</p>
                    <form action="{{ route('user.cart.add') }}" method="POST" class="mt-1">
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
            {{ $books->links() }}
        </div>
    </section>
</div>

<style>
.card-choice {
    @apply relative cursor-pointer rounded-lg h-28 bg-gray-200 hover:bg-gray-300 flex items-center justify-center 
           transition-all duration-300 shadow-md font-semibold text-lg text-gray-700;
}

@keyframes fadeIn {
    from { opacity: 0; transform: translateY(10px); }
    to { opacity: 1; transform: translateY(0); }
}
.animate-fadeIn {
    animation: fadeIn 0.5s ease-in-out;
}
</style>

<script>
    function showCategoryList() {
        window.location = "{{ route('user.books.index') }}?filter=category";
    }
</script>
@endsection
