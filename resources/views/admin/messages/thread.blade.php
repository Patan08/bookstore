@extends('layouts.app')

@section('content')
<div class="flex flex-col h-[calc(100vh-4rem)] mt-4">
    {{-- Header dengan back --}}
    <div class="flex items-center p-4 border-b bg-gray-50">
        <a href="{{ route('admin.messages.index') }}" class="text-blue-500 hover:underline mr-4">&larr; Back</a>
        <img src="{{ $user->profile_photo_url ?? 'https://ui-avatars.com/api/?name='.$user->name }}" 
             class="w-10 h-10 rounded-full mr-3">
        <div class="font-semibold text-lg">{{ $user->name }}</div>
    </div>

    {{-- Chat container --}}
    <div id="chatContainer" class="flex-1 overflow-y-auto p-4 bg-gray-100 flex flex-col space-y-4">
        @foreach($messages as $msg)
            {{-- User message kiri --}}
            <div class="flex justify-start">
                <div class="bg-white p-3 rounded-lg shadow max-w-xl">
                    <p class="text-sm font-semibold text-gray-700">{{ $msg->user->name }}</p>
                    <p>{{ $msg->message }}</p>
                    <span class="text-xs text-gray-400">{{ $msg->created_at->format('d M H:i') }}</span>
                </div>
            </div>

            {{-- Admin replies kanan --}}
            @foreach($msg->replies as $reply)
                <div class="flex justify-end">
                    <div class="bg-indigo-500 text-white p-3 rounded-lg shadow max-w-xl">
                        <p class="text-sm font-semibold">{{ $reply->admin ? $reply->admin->name : 'Admin' }}</p>
                        <p>{{ $reply->message }}</p>
                        <span class="text-xs text-gray-200">{{ $reply->created_at->format('d M H:i') }}</span>
                    </div>
                </div>
            @endforeach
        @endforeach
    </div>

    {{-- Input reply admin --}}
    <div class="border-t p-4 bg-white">
        <form action="{{ route('admin.messages.reply', $messages->last()->id ?? 0) }}" method="POST" class="flex space-x-2">
            @csrf
            <textarea name="message" class="flex-1 border rounded px-3 py-2" rows="2" placeholder="Balas pesan..." required></textarea>
            <button type="submit" class="bg-indigo-500 text-white px-4 py-2 rounded">Kirim</button>
        </form>
    </div>
</div>

<script>
    // Auto scroll ke pesan terakhir
    function scrollToBottom() {
        const chatContainer = document.getElementById('chatContainer');
        if(chatContainer) chatContainer.scrollTop = chatContainer.scrollHeight;
    }

    document.addEventListener('DOMContentLoaded', () => {
        scrollToBottom();
    });
</script>
@endsection
