@extends('layouts.app')

@section('content')
<div class="flex flex-col md:flex-row min-h-screen bg-gray-100">
    <main class="flex-1 flex justify-center items-start p-4 md:p-8 mt-4 md:mt-16">
        <div class="w-full max-w-md bg-white rounded-xl shadow-lg p-8">
            <h2 class="text-2xl font-bold mb-6 text-blue-700">Edit Profile</h2>

            @if(session('status'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                    {{ session('status') }}
                </div>
            @endif

            <form action="{{ route('profile.update') }}" method="POST">
                @csrf
                @method('PUT')

                <!-- Name -->
                <div class="mb-4">
                    <label class="block font-medium text-gray-700">Name</label>
                    <input type="text" name="name" value="{{ old('name',$user->name) }}"
                        class="w-full border border-gray-300 rounded px-3 py-2 focus:ring-2 focus:ring-blue-400">
                    @error('name') <p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
                </div>

                <!-- Email -->
                <div class="mb-4">
                    <label class="block font-medium text-gray-700">Email</label>
                    <input type="email" name="email" value="{{ old('email',$user->email) }}"
                        class="w-full border border-gray-300 rounded px-3 py-2 focus:ring-2 focus:ring-blue-400">
                    @error('email') <p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
                </div>

                <!-- Phone -->
                <div class="mb-4">
                    <label class="block font-medium text-gray-700">Phone (optional)</label>
                    <input type="text" name="phone" value="{{ old('phone',$user->phone) }}"
                        class="w-full border border-gray-300 rounded px-3 py-2 focus:ring-2 focus:ring-blue-400">
                    @error('phone') <p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
                </div>

                <!-- Address -->
                <div class="mb-4">
                    <label class="block font-medium text-gray-700">Address (optional)</label>
                    <textarea name="address" rows="2"
                        class="w-full border border-gray-300 rounded px-3 py-2 focus:ring-2 focus:ring-blue-400">{{ old('address',$user->address) }}</textarea>
                    @error('address') <p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
                </div>

                <!-- Password -->
                <div class="mb-4">
                    <label class="block font-medium text-gray-700">New Password (optional)</label>
                    <input type="password" name="password"
                        class="w-full border border-gray-300 rounded px-3 py-2 focus:ring-2 focus:ring-blue-400">
                    @error('password') <p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
                </div>

                <!-- Confirm Password -->
                <div class="mb-6">
                    <label class="block font-medium text-gray-700">Confirm New Password</label>
                    <input type="password" name="password_confirmation"
                        class="w-full border border-gray-300 rounded px-3 py-2 focus:ring-2 focus:ring-blue-400">
                </div>

                <div class="flex flex-col md:flex-row justify-between items-center gap-4">
                    <button type="submit"
                        class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 w-full md:w-auto transition">Save Changes</button>

                    <form action="{{ route('profile.destroy') }}" method="POST" onsubmit="return confirm('Hapus akun?');" class="w-full md:w-auto">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                            class="bg-red-600 text-white px-4 py-2 rounded hover:bg-red-700 w-full md:w-auto transition">Delete Account</button>
                    </form>
                </div>
            </form>
        </div>
    </main>
</div>
@endsection
