@extends('layouts.app')

@section('content')
<div class="w-full bg-gray-50 px-4">

  {{-- Carousel Promo --}}
  <div class="w-full relative mt-2 rounded-lg overflow-hidden">
      <div class="relative w-full h-[12vh] sm:h-[15vh]">
          @foreach(['promo1.jpg','promo2.jpg','promo3.jpg'] as $index => $img)
          <div class="carousel-item absolute w-full h-full transition-opacity duration-700 ease-in-out {{ $index === 0 ? 'opacity-100' : 'opacity-0' }}">
              <img src="{{ asset('images/'.$img) }}" class="w-full h-full object-cover object-center" alt="Promo {{ $index+1 }}">
          </div>
          @endforeach
      </div>
  </div>

  {{-- Search Bar --}}
  <div class="my-6 flex justify-center">
      <form action="{{ route('user.books.index') }}" method="GET" class="w-full md:w-1/2">
          <input type="text" name="search" placeholder="Cari buku..." 
                 class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400 focus:border-blue-400">
      </form>
  </div>

  {{-- New Release --}}
  <section class="my-6">
      <div class="flex justify-between items-center mb-4">
          <h2 class="text-xl font-semibold">New Release</h2>
          <a href="{{ route('user.books.index') }}" class="text-blue-500 hover:underline text-sm">Browse Our Books</a>
      </div>
      <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-4">
          @foreach($latestBooks as $book)
          @php
              $inWishlist = auth()->check() ? in_array($book->id, auth()->user()->wishlists()->pluck('book_id')->toArray()) : false;
              $wishlistItem = $inWishlist ? auth()->user()->wishlists()->where('book_id', $book->id)->first() : null;
          @endphp
          <div class="bg-white rounded-lg shadow-lg hover:shadow-2xl transition transform hover:scale-105 flex flex-col relative">

              {{-- Cover --}}
              <div class="w-full aspect-[2/3] overflow-hidden rounded-t-lg">
                  <img src="{{ asset('images/'.$book->cover_image) }}" class="w-full h-full object-cover object-center" alt="{{ $book->title }}">
              </div>

              {{-- Info & Wishlist --}}
              <div class="flex-1 flex flex-col justify-between p-2">
                  <div class="flex justify-between items-start mb-1">
                      <div class="overflow-hidden cursor-pointer" onclick="window.location='{{ route('user.books.show', $book->id) }}'">
                          <h3 class="text-sm font-semibold truncate">{{ $book->title }}</h3>
                          <p class="text-gray-500 text-xs truncate">{{ $book->author }}</p>
                      </div>

                      @auth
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
                      @endauth
                  </div>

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
  </section>

  {{-- Top Seller --}}
  <section class="my-8">
      <div class="flex justify-between items-center mb-4">
          <h2 class="text-xl font-semibold">Top Seller</h2>
          <a href="{{ route('user.books.index') }}" class="text-blue-500 hover:underline text-sm">Browse Our Books</a>
      </div>
      <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-4">
          @foreach($topSellerBooks as $book)
          @php
              $inWishlist = auth()->check() ? in_array($book->id, auth()->user()->wishlists()->pluck('book_id')->toArray()) : false;
              $wishlistItem = $inWishlist ? auth()->user()->wishlists()->where('book_id', $book->id)->first() : null;
          @endphp
          <div class="bg-white rounded-lg shadow-lg hover:shadow-2xl transition transform hover:scale-105 flex flex-col relative">

              {{-- Cover --}}
              <div class="w-full aspect-[2/3] overflow-hidden rounded-t-lg">
                  <img src="{{ asset('images/'.$book->cover_image) }}" class="w-full h-full object-cover object-center" alt="{{ $book->title }}">
              </div>

              {{-- Info & Wishlist --}}
              <div class="flex-1 flex flex-col justify-between p-2">
                  <div class="flex justify-between items-start mb-1">
                      <div class="overflow-hidden cursor-pointer" onclick="window.location='{{ route('user.books.show', $book->id) }}'">
                          <h3 class="text-sm font-semibold truncate">{{ $book->title }}</h3>
                          <p class="text-gray-500 text-xs truncate">{{ $book->author }}</p>
                      </div>

                      @auth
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
                      @endauth
                  </div>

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
  </section>
</div>

{{-- Carousel JS --}}
<script>
    let items = document.querySelectorAll('.carousel-item');
    let currentIndex = 0;

    function showNext() {
        items[currentIndex].classList.remove('opacity-100');
        items[currentIndex].classList.add('opacity-0');
        currentIndex = (currentIndex + 1) % items.length;
        items[currentIndex].classList.remove('opacity-0');
        items[currentIndex].classList.add('opacity-100');
    }

    setInterval(showNext, 5000);
</script>
@endsection
