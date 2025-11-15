@extends('layouts.app')

@section('content')
<div class="container mx-auto px-6 py-12 mt-7">

    {{-- Header --}}
    <div class="text-center mb-16 ">
        <h1 class="text-4xl font-bold text-gray-800 animate-fadeInDown mb-4">About Us</h1>
        <p class="text-gray-600 text-lg animate-fadeInDown">Discover our story, mission, and our amazing team</p>
    </div>

    {{-- About Section --}}
    <div class="bg-indigo-100 rounded-xl shadow-lg p-8 mb-16 animate-fadeInUp">
        <h2 class="text-3xl font-semibold text-gray-800 mb-4">Our Story</h2>
        <p class="text-gray-700 leading-relaxed text-lg mb-4">
            Welcome to <strong>BookStore</strong>! We are passionate about connecting readers with the best books available. 
            Our mission is to make quality books accessible to everyone while providing exceptional customer service and a delightful shopping experience.
        </p>

        <h2 class="text-3xl font-semibold text-gray-800 mt-6 mb-4">Mission & Vision</h2>
        <ul class="list-disc list-inside text-gray-700 text-lg space-y-2">
            <li>Provide a wide variety of books for all ages and interests</li>
            <li>Deliver orders efficiently and reliably</li>
            <li>Build a strong community of book lovers</li>
        </ul>
    </div>

    {{-- Horizontal Separator --}}
    <div class="border-t border-gray-300 mb-16"></div>

    {{-- Statistics Cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-8 sm:divide-x sm:divide-gray-300 mb-16">
        <div class="bg-white shadow-lg rounded-xl p-6 flex flex-col items-center transform hover:-translate-y-1 hover:shadow-2xl transition duration-300">
            <!-- Book Icon -->
            <svg xmlns="http://www.w3.org/2000/svg" class="w-12 h-12 text-indigo-600 mb-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 0a2 2 0 00-2-2H6a2 2 0 00-2 2v16a2 2 0 002 2h4a2 2 0 002-2v-2m0 0h6a2 2 0 002-2V8a2 2 0 00-2-2h-6z" />
            </svg>
            <p class="text-gray-600">Total Books</p>
            <p class="text-2xl font-bold text-gray-800">{{ $stats['books'] }}</p>
        </div>

        <div class="bg-white shadow-lg rounded-xl p-6 flex flex-col items-center transform hover:-translate-y-1 hover:shadow-2xl transition duration-300">
            <!-- Users Icon -->
            <svg xmlns="http://www.w3.org/2000/svg" class="w-12 h-12 text-green-600 mb-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a4 4 0 00-4-4h-1M9 20H4v-2a4 4 0 014-4h1m6-4a4 4 0 11-8 0 4 4 0 018 0z" />
            </svg>
            <p class="text-gray-600">Total Users</p>
            <p class="text-2xl font-bold text-gray-800">{{ $stats['users'] }}</p>
        </div>

        <div class="bg-white shadow-lg rounded-xl p-6 flex flex-col items-center transform hover:-translate-y-1 hover:shadow-2xl transition duration-300">
            <!-- Orders Icon -->
            <svg xmlns="http://www.w3.org/2000/svg" class="w-12 h-12 text-yellow-600 mb-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13l-1.5 7h13L17 13M7 13H3m10 0v6m0-6H7" />
            </svg>
            <p class="text-gray-600">Total Orders</p>
            <p class="text-2xl font-bold text-gray-800">{{ $stats['orders'] }}</p>
        </div>
    </div>

    {{-- Horizontal Separator --}}
    <div class="border-t border-gray-300 mb-16"></div>

    {{-- Team Section --}}
    <div class="space-y-8">
        <h2 class="text-3xl font-semibold text-gray-800 text-center mb-6">Meet Our Team</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-8">
            @foreach($team as $member)
                <div class="bg-white rounded-xl shadow-lg p-6 flex flex-col items-center text-center transform hover:-translate-y-2 hover:shadow-2xl transition duration-300">
                    <img src="{{ $member->profile_photo_url ?? 'https://ui-avatars.com/api/?name='.$member->name }}" 
                         class="w-28 h-28 rounded-full mb-4 border-4 border-indigo-300" alt="{{ $member->name }}">
                    <p class="font-semibold text-gray-800 text-lg">{{ $member->name }}</p>
                    <p class="text-gray-600 text-sm">Admin</p>
                </div>
            @endforeach
        </div>
    </div>

</div>

<style>
@keyframes fadeInDown {
    0% { opacity: 0; transform: translateY(-20px);}
    100% { opacity: 1; transform: translateY(0);}
}
@keyframes fadeInUp {
    0% { opacity: 0; transform: translateY(20px);}
    100% { opacity: 1; transform: translateY(0);}
}
.animate-fadeInDown { animation: fadeInDown 0.6s ease-out forwards; }
.animate-fadeInUp { animation: fadeInUp 0.6s ease-out forwards; }
</style>
@endsection
