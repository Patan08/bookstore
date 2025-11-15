<nav class="fixed top-0 right-0 left-0 bg-white shadow-sm h-14 flex justify-between items-center px-6 z-40">
    {{-- Left side --}}
    <div class="flex items-center space-x-3">
        {{-- Hamburger menu for mobile --}}
        <button @click="mobileSidebarOpen = true" class="md:hidden p-2 rounded hover:bg-gray-100">
    <i data-feather="menu"></i>
</button>


        {{-- Logo --}}
        <div class="flex items-center space-x-2">
            <i data-feather="book-open" class="text-indigo-600"></i>
            <span class="font-semibold text-gray-800">BookStore</span>
        </div>
    </div>

    {{-- Right side --}}
    <div class="flex items-center space-x-3">
        @auth
            {{-- User dropdown --}}
            <div class="relative" x-data="{ open: false }">
                {{-- Trigger --}}
                <button @click="open = !open" class="flex items-center space-x-2 focus:outline-none">
                    <span class="hidden sm:block font-medium text-gray-700">{{ auth()->user()->name }}</span>
                    <img src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name) }}" 
                         alt="avatar"
                         class="w-9 h-9 rounded-full border cursor-pointer hover:scale-105 transition-transform">
                    <i data-feather="chevron-down" class="w-4 h-4 text-gray-500"></i>
                </button>

                {{-- Dropdown menu --}}
                <div
                    x-show="open"
                    @click.away="open = false"
                    x-transition
                    class="absolute right-0 mt-3 w-44 bg-white border border-gray-200 rounded-md shadow-lg py-1 z-50"
                >
                    {{-- <a href="{{ route('profile.edit') }}" 
                       class="flex items-center gap-2 px-4 py-2 text-sm text-gray-700 hover:bg-indigo-50">
                        <i data-feather="user" class="w-4 h-4 text-gray-500"></i>
                        Profile
                    </a> --}}

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit"
                                class="w-full text-left flex items-center gap-2 px-4 py-2 text-sm text-gray-700 hover:bg-red-50">
                            <i data-feather="log-out" class="w-4 h-4 text-gray-500"></i>
                            Logout
                        </button>
                    </form>
                </div>
            </div>
        @else
            {{-- Guest links --}}
            <a href="{{ route('login') }}" class="text-gray-700 font-medium hover:text-indigo-600">Login</a>
            <a href="{{ route('register') }}" class="bg-indigo-600 text-white px-3 py-1.5 rounded-md hover:bg-indigo-700 text-sm font-medium">Register</a>
        @endauth
    </div>
</nav>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        feather.replace();
    });
</script>
