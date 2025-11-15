{{-- ================= DESKTOP SIDEBAR ================= --}}
<aside 
    id="sidebar"
    class="hidden md:flex flex-col bg-[#0c1a2b] text-white transition-all duration-300 h-[calc(100vh-3.5rem)] mt-14 fixed left-0 z-30 shadow-lg"
    :class="sidebarOpen ? 'w-64' : 'w-20'"
>
    {{-- HEADER --}}
    <div class="relative flex items-center border-b border-white/10 h-16 px-4 justify-between">
        <div class="flex items-center space-x-2" x-show="sidebarOpen" x-transition>
            <i data-feather="book-open" class="w-6 h-6 text-indigo-400"></i>
            <span class="font-semibold text-lg">BookStore</span>
        </div>
    </div>

    {{-- NAVIGATION --}}
    <nav class="mt-6 space-y-2 flex-1 px-2">

        {{-- Dashboard --}}
        <a href="{{ route('user.dashboard') }}" 
           class="flex items-center justify-start w-full px-4 py-3 rounded-lg hover:bg-indigo-600 transition
           {{ request()->routeIs('user.dashboard') ? 'bg-indigo-600' : '' }}">
            <i data-feather="home" class="w-5 h-5 shrink-0"></i>
            <span x-show="sidebarOpen" x-transition class="ml-3 text-sm">Dashboard</span>
        </a>

        {{-- Books Dropdown --}}
        <div x-data="{ open: {{ request()->is('user/books*') ? 'true' : 'false' }} }" class="relative">
            <button @click="open = !open" 
                    class="flex items-center justify-between w-full px-4 py-3 rounded-lg hover:bg-indigo-600 transition
                    {{ request()->is('user/books*') ? 'bg-indigo-600' : '' }}">
                <div class="flex items-center space-x-3">
                    <i data-feather="book-open" class="w-5 h-5 shrink-0"></i>
                    <span x-show="sidebarOpen" x-transition class="text-sm">Books</span>
                </div>
                <i data-feather="chevron-down" class="w-4 h-4" x-show="sidebarOpen" x-transition></i>
            </button>

            {{-- Dropdown list --}}
            <div x-show="open" x-transition class="mt-1 space-y-1 pl-6 overflow-hidden">
                <a href="{{ route('user.books.index') }}?filter=top-seller" 
                   class="block px-4 py-2 rounded hover:bg-indigo-500 text-sm {{ request('filter')=='top-seller' ? 'bg-indigo-600' : '' }}">Top Seller</a>
                <a href="{{ route('user.books.index') }}?filter=new-release" 
                   class="block px-4 py-2 rounded hover:bg-indigo-500 text-sm {{ request('filter')=='new-release' ? 'bg-indigo-600' : '' }}">New Release</a>
                <a href="{{ route('user.books.index') }}?filter=promo" 
                   class="block px-4 py-2 rounded hover:bg-indigo-500 text-sm {{ request('filter')=='promo' ? 'bg-indigo-600' : '' }}">Promo</a>
            </div>
        </div>

        {{-- Cart --}}
        <a href="{{ route('user.cart.index') }}" 
           class="flex items-center justify-start w-full px-4 py-3 rounded-lg hover:bg-indigo-600 transition
           {{ request()->routeIs('user.cart.*') ? 'bg-indigo-600' : '' }}">
            <i data-feather="shopping-bag" class="w-5 h-5 shrink-0"></i>
            <span x-show="sidebarOpen" x-transition class="ml-3 text-sm">Cart</span>
        </a>

        {{-- Orders --}}
        <a href="{{ route('user.orders.index') }}" 
           class="flex items-center justify-start w-full px-4 py-3 rounded-lg hover:bg-indigo-600 transition
           {{ request()->routeIs('user.orders.*') ? 'bg-indigo-600' : '' }}">
            <i data-feather="package" class="w-5 h-5 shrink-0"></i>
            <span x-show="sidebarOpen" x-transition class="ml-3 text-sm">Orders</span>
        </a>

        {{-- Wishlist --}}
        <a href="{{ route('user.wishlist.index') }}" 
           class="flex items-center justify-start w-full px-4 py-3 rounded-lg hover:bg-indigo-600 transition
           {{ request()->routeIs('user.wishlist.*') ? 'bg-indigo-600' : '' }}">
            <i data-feather="heart" class="w-5 h-5 shrink-0"></i>
            <span x-show="sidebarOpen" x-transition class="ml-3 text-sm">Wishlist</span>
        </a>

        {{-- Chat --}}
        <a href="{{ route('user.messages.index') }}" 
           class="flex items-center justify-start w-full px-4 py-3 rounded-lg hover:bg-indigo-600 transition
           {{ request()->routeIs('user.messages.*') ? 'bg-indigo-600' : '' }}">
            <i data-feather="message-circle" class="w-5 h-5 shrink-0"></i>
            <span x-show="sidebarOpen" x-transition class="ml-3 text-sm">Chat Admin</span>
        </a>

        {{-- About Us --}}
        <a href="{{ route('user.about') }}" 
           class="flex items-center justify-start w-full px-4 py-3 rounded-lg hover:bg-indigo-600 transition
           {{ request()->routeIs('user.about') ? 'bg-indigo-600' : '' }}">
            <i data-feather="info" class="w-5 h-5 shrink-0"></i>
            <span x-show="sidebarOpen" x-transition class="ml-3 text-sm">About Us</span>
        </a>

    </nav>
</aside>



<aside class="fixed inset-y-0 left-0 w-64 bg-[#0c1a2b] text-white z-50 transform -translate-x-full transition-transform duration-300 md:hidden"
       :class="mobileSidebarOpen ? 'translate-x-0' : '-translate-x-full'">
    <div class="flex items-center justify-between h-16 px-4 border-b border-white/10">
        <div class="flex items-center space-x-2">
            <i data-feather="book-open" class="w-6 h-6 text-indigo-400"></i>
            <span class="font-semibold text-lg">BookStore</span>
        </div>
        <button @click="mobileSidebarOpen = false">
            <i data-feather="x" class="w-5 h-5"></i>
        </button>
    </div>

    <nav class="mt-4 space-y-2 px-2">
        <a href="{{ route('user.dashboard') }}" class="flex items-center px-4 py-3 rounded-lg hover:bg-indigo-600 transition {{ request()->routeIs('user.dashboard') ? 'bg-indigo-600' : '' }}">
            <i data-feather="home" class="w-5 h-5 shrink-0"></i>
            <span class="ml-3 text-sm">Dashboard</span>
        </a>

        <a href="{{ route('user.books.index') }}" class="flex items-center px-4 py-3 rounded-lg hover:bg-indigo-600 transition {{ request()->is('user/books*') ? 'bg-indigo-600' : '' }}">
            <i data-feather="book-open" class="w-5 h-5 shrink-0"></i>
            <span class="ml-3 text-sm">Books</span>
        </a>

        <a href="{{ route('user.cart.index') }}" class="flex items-center px-4 py-3 rounded-lg hover:bg-indigo-600 transition {{ request()->routeIs('user.cart.*') ? 'bg-indigo-600' : '' }}">
            <i data-feather="shopping-bag" class="w-5 h-5 shrink-0"></i>
            <span class="ml-3 text-sm">Cart</span>
        </a>

        <a href="{{ route('user.orders.index') }}" class="flex items-center px-4 py-3 rounded-lg hover:bg-indigo-600 transition {{ request()->routeIs('user.orders.*') ? 'bg-indigo-600' : '' }}">
            <i data-feather="package" class="w-5 h-5 shrink-0"></i>
            <span class="ml-3 text-sm">Orders</span>
        </a>

        <a href="{{ route('user.wishlist.index') }}" class="flex items-center px-4 py-3 rounded-lg hover:bg-indigo-600 transition {{ request()->routeIs('user.wishlist.*') ? 'bg-indigo-600' : '' }}">
            <i data-feather="heart" class="w-5 h-5 shrink-0"></i>
            <span class="ml-3 text-sm">Wishlist</span>
        </a>

        <a href="{{ route('user.messages.index') }}" class="flex items-center px-4 py-3 rounded-lg hover:bg-indigo-600 transition {{ request()->routeIs('user.messages.*') ? 'bg-indigo-600' : '' }}">
            <i data-feather="message-circle" class="w-5 h-5 shrink-0"></i>
            <span class="ml-3 text-sm">Chat Admin</span>
        </a>

        <a href="{{ route('user.about') }}" class="flex items-center px-4 py-3 rounded-lg hover:bg-indigo-600 transition {{ request()->routeIs('user.about') ? 'bg-indigo-600' : '' }}">
            <i data-feather="info" class="w-5 h-5 shrink-0"></i>
            <span class="ml-3 text-sm">About Us</span>
        </a>
    </nav>
</aside>

{{-- Overlay untuk klik di luar sidebar --}}
<div class="md:hidden fixed inset-0 z-40 bg-black/30" x-show="mobileSidebarOpen" @click="mobileSidebarOpen = false"></div>

<script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
<script>
    document.addEventListener('alpine:init', () => {
        Alpine.effect(() => feather.replace());
    });
</script>
