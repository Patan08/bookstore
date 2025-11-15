<!DOCTYPE html>
<html lang="en" x-data="{ sidebarOpen: true, mobileSidebarOpen: false }">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'BookStore') }} - Dashboard</title>
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://unpkg.com/feather-icons"></script>
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
</head>

<body class="bg-[#f4f6fb] text-gray-800 flex flex-col min-h-screen overflow-auto">

    {{-- NAVBAR --}}
    @include('layouts.navbar')

    <div class="flex flex-1 overflow-hidden">

        {{-- SIDEBAR --}}
@if(Auth::check() && Auth::user()->role === 'admin')
    @include('layouts.admin.sidebar')
@elseif(Auth::check())
    @include('layouts.sidebar')
@else
    {{-- Guest, bisa tampilkan sidebar kosong atau versi guest --}}
    @include('layouts.sidebar')
@endif

        {{-- MAIN CONTENT --}}
        <main 
    class="flex-1 overflow-y-auto transition-all duration-300 px-4 sm:px-6 md:px-8
           {{ Auth::check() ? (Auth::user()->role === 'admin' ? 'pt-15' : 'pt-6') : 'pt-6' }}"
    :class="sidebarOpen ? 'md:ml-64' : 'md:ml-20'">


            @yield('content')

        </main>
    </div>

    <script>feather.replace();</script>
</body>
</html>
