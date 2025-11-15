@extends('layouts.app')

@section('content')
<div class="container mx-auto p-6 mt-20 h-[calc(100vh-4rem)] flex flex-col">
    <h1 class="text-2xl font-bold mb-6">Daftar User</h1>

    {{-- Form Search --}}
    <form action="{{ route('admin.users.index') }}" method="GET" class="mb-4 flex space-x-2">
        <input type="text" name="search" placeholder="Cari nama user..." 
               value="{{ request('search') }}" 
               class="flex-1 border rounded px-3 py-2">

        <input type="number" name="user_id" placeholder="Filter ID" 
               value="{{ request('user_id') }}" 
               class="w-32 border rounded px-3 py-2">

        <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded">
            Cari
        </button>
    </form>

    <div class="flex-1 overflow-y-auto bg-gray-50 rounded shadow">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-100">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">ID</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nama</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Email</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Role</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Aksi</th>
                </tr>
            </thead>

            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($users as $user)
                <tr>
                    <td class="px-6 py-4">{{ $user->id }}</td>
                    <td class="px-6 py-4">{{ $user->name }}</td>
                    <td class="px-6 py-4">{{ $user->email }}</td>
                    <td class="px-6 py-4">{{ $user->role }}</td>

                    <td class="px-6 py-4">
                        <a href="{{ route('admin.messages.showUser', $user->id) }}" 
                           class="text-green-600 hover:underline font-semibold">
                            Chat
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-6 py-4 text-center text-gray-500">
                        Tidak ada user ditemukan.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Pagination --}}
    <div class="mt-4">
        {{ $users->withQueryString()->links() }}
    </div>
</div>
@endsection
