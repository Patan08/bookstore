{{-- ADMIN SIDEBAR --}}
<aside 
    id="sidebar"
    class="hidden md:flex flex-col bg-[#111827] text-white transition-all duration-300 h-[calc(100vh-3.5rem)] mt-14 fixed left-0 z-30 shadow-lg"
    :class="sidebarOpen ? 'w-64' : 'w-20'"
>
    {{-- HEADER --}}
    <div class="relative flex items-center border-b border-white/10 h-16 px-4 justify-between">
        <div class="flex items-center space-x-2" x-show="sidebarOpen" x-transition>
            <i data-feather="settings" class="w-6 h-6 text-indigo-400"></i>
            <span class="font-semibold text-lg">Admin Panel</span>
        </div>
    </div>

    {{-- NAVIGATION --}}
    <nav class="mt-6 space-y-2 flex-1">

        {{-- Dashboard --}}
        <a href="{{ route('admin.dashboard') }}" 
           class="flex items-center px-4 py-3 rounded-lg justify-center md:justify-start transition-all duration-200 
                  {{ request()->routeIs('admin.dashboard') ? 'bg-indigo-600 text-white' : 'hover:bg-indigo-600' }}">
            <i data-feather="home" class="w-5 h-5 shrink-0"></i>
            <span x-show="sidebarOpen" x-transition class="ml-3 text-sm">Dashboard</span>
        </a>

        {{-- Books --}}
        <a href="{{ route('admin.books.index') }}" 
           class="flex items-center px-4 py-3 rounded-lg justify-center md:justify-start transition-all duration-200 
                  {{ request()->routeIs('admin.books.*') ? 'bg-indigo-600 text-white' : 'hover:bg-indigo-600' }}">
            <i data-feather="book" class="w-5 h-5 shrink-0"></i>
            <span x-show="sidebarOpen" x-transition class="ml-3 text-sm">Books</span>
        </a>

        {{-- Categories --}}
        <a href="{{ route('admin.categories.index') }}" 
           class="flex items-center px-4 py-3 rounded-lg justify-center md:justify-start transition-all duration-200 
                  {{ request()->routeIs('admin.categories.*') ? 'bg-indigo-600 text-white' : 'hover:bg-indigo-600' }}">
            <i data-feather="layers" class="w-5 h-5 shrink-0"></i>
            <span x-show="sidebarOpen" x-transition class="ml-3 text-sm">Categories</span>
        </a>

        {{-- Orders --}}
        <a href="{{ route('admin.orders.index') }}" 
           class="flex items-center px-4 py-3 rounded-lg justify-center md:justify-start transition-all duration-200 
                  {{ request()->routeIs('admin.orders.*') ? 'bg-indigo-600 text-white' : 'hover:bg-indigo-600' }}">
            <i data-feather="package" class="w-5 h-5 shrink-0"></i>
            <span x-show="sidebarOpen" x-transition class="ml-3 text-sm">Orders</span>
        </a>

        {{-- Users --}}
        <a href="{{ route('admin.users.index') }}" 
           class="flex items-center px-4 py-3 rounded-lg justify-center md:justify-start transition-all duration-200 
                  {{ request()->routeIs('admin.users.*') ? 'bg-indigo-600 text-white' : 'hover:bg-indigo-600' }}">
            <i data-feather="users" class="w-5 h-5 shrink-0"></i>
            <span x-show="sidebarOpen" x-transition class="ml-3 text-sm">Users</span>
        </a>

        {{-- Messages (optional if admin gets user messages) --}}
        <a href="{{ route('admin.messages.index') ?? '#' }}" 
           class="flex items-center px-4 py-3 rounded-lg justify-center md:justify-start transition-all duration-200 
                  {{ request()->routeIs('admin.messages.*') ? 'bg-indigo-600 text-white' : 'hover:bg-indigo-600' }}">
            <i data-feather="mail" class="w-5 h-5 shrink-0"></i>
            <span x-show="sidebarOpen" x-transition class="ml-3 text-sm">Messages</span>
        </a>
    </nav>
</aside>

{{-- MOBILE SIDEBAR --}}
<div 
    class="fixed inset-0 z-50 bg-black/50 flex md:hidden"
    x-show="mobileMenu"
    x-transition.opacity
    @click.self="mobileMenu = false"
>
    <div 
        class="bg-[#0c1a2b] text-white w-64 h-full shadow-lg p-4 space-y-4"
        x-transition:enter="transition transform ease-out duration-300"
        x-transition:enter-start="-translate-x-full"
        x-transition:enter-end="translate-x-0"
        x-transition:leave="transition transform ease-in duration-200"
        x-transition:leave-start="translate-x-0"
        x-transition:leave-end="-translate-x-full"
    >
        <div class="flex justify-between items-center mb-4">
            <div class="flex items-center space-x-2">
                <i data-feather="settings" class="text-indigo-400"></i>
                <span class="font-semibold text-lg">Admin Panel</span>
            </div>
            <button @click="mobileMenu = false" class="p-1 hover:bg-white/10 rounded">
                <i data-feather="x"></i>
            </button>
        </div>

        <nav class="space-y-1">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center px-3 py-2 rounded hover:bg-indigo-600 transition"><i data-feather="home" class="w-5 h-5"></i><span class="ml-3">Dashboard</span></a>
            <a href="{{ route('admin.books.index') }}" class="flex items-center px-3 py-2 rounded hover:bg-indigo-600 transition"><i data-feather="book-open" class="w-5 h-5"></i><span class="ml-3">Books</span></a>
            <a href="{{ route('admin.categories.index') }}" class="flex items-center px-3 py-2 rounded hover:bg-indigo-600 transition"><i data-feather="grid" class="w-5 h-5"></i><span class="ml-3">Categories</span></a>
            <a href="{{ route('admin.orders.index') }}" class="flex items-center px-3 py-2 rounded hover:bg-indigo-600 transition"><i data-feather="shopping-bag" class="w-5 h-5"></i><span class="ml-3">Orders</span></a>
            <a href="{{ route('admin.users.index') }}" class="flex items-center px-3 py-2 rounded hover:bg-indigo-600 transition"><i data-feather="users" class="w-5 h-5"></i><span class="ml-3">Users</span></a>
        </nav>
    </div>
</div>
