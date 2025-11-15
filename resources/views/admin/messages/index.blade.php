@extends('layouts.app')

@section('content')
<div class="flex flex-col h-[calc(100vh-4rem)] mt-4"> {{-- full page minus navbar --}}
    {{-- Header --}}
    <div class="p-4 font-semibold text-xl border-b">Daftar Chat User</div>

    {{-- List user --}}
    <div class="flex-1 overflow-y-auto bg-gray-50">
        @foreach($users as $user)
            @php
                $lastMessage = $user->messages()->latest()->first();
                $unread = $user->messages()->where('admin_id', null)->count();
            @endphp
            <a href="{{ route('admin.messages.showUser', $user->id) }}"
               class="flex items-center p-4 border-b hover:bg-gray-200">
                <img src="{{ $user->profile_photo_url ?? 'https://ui-avatars.com/api/?name='.$user->name }}" 
                     class="w-12 h-12 rounded-full" alt="avatar">
                <div class="ml-4 flex-1">
                    <div class="font-semibold">{{ $user->name }}</div>
                    <div class="text-sm text-gray-600 truncate">{{ $lastMessage->message ?? '' }}</div>
                </div>
                @if($unread > 0)
                    <span class="bg-red-500 text-white text-xs px-2 py-1 rounded-full">{{ $unread }}</span>
                @endif
            </a>
        @endforeach
    </div>
</div>
@endsection
