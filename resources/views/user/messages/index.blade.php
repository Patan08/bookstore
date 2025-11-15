@extends('layouts.app')

@section('content')
<div class="container mx-auto p-6 mt-20">
    <h1 class="text-2xl font-bold mb-6">Chat dengan Admin</h1>

    <div class="flex flex-col h-[calc(100vh-10rem)] border rounded-lg overflow-hidden shadow-lg">

        {{-- Chat List --}}
        <div id="chatContainer" class="flex-1 p-4 overflow-y-auto bg-gray-50 space-y-4 flex flex-col">
            @foreach($messages as $msg)
                {{-- Pesan user --}}
                <div class="flex justify-end">
                    <div class="bg-blue-500 text-white p-3 rounded-lg shadow max-w-xl">
                        <p class="text-sm font-semibold">Anda</p>
                        <p>{{ $msg->message }}</p>
                        <span class="text-xs text-gray-200">{{ $msg->created_at->format('d M H:i') }}</span>
                    </div>
                </div>

                {{-- Balasan admin --}}
                @foreach($msg->replies as $reply)
                    <div class="flex justify-start">
                        <div class="bg-gray-200 text-gray-800 p-3 rounded-lg shadow max-w-xl">
                            <p class="text-sm font-semibold">{{ $reply->admin ? $reply->admin->name : 'Admin' }}</p>
                            <p>{{ $reply->message }}</p>
                            <span class="text-xs text-gray-500">{{ $reply->created_at->format('d M H:i') }}</span>
                        </div>
                    </div>
                @endforeach
            @endforeach
        </div>

        {{-- Input Pesan Baru --}}
        <div class="border-t p-4 bg-white">
            <form id="messageForm" action="{{ route('user.messages.store') }}" method="POST" class="flex space-x-2">
                @csrf
                <textarea name="message" id="messageInput" class="flex-1 border rounded px-3 py-2" rows="2" placeholder="Tulis pesan baru..." required></textarea>
                <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded">Kirim</button>
            </form>
        </div>
    </div>
</div>

<script>
    // Fungsi scroll ke bawah
    function scrollToBottom() {
        const chatContainer = document.getElementById('chatContainer');
        if(chatContainer) chatContainer.scrollTop = chatContainer.scrollHeight;
    }

    // Scroll ke bawah saat halaman load
    document.addEventListener('DOMContentLoaded', () => {
        scrollToBottom();
    });

    // Scroll ke bawah saat form dikirim (tanpa reload, optional jika pakai AJAX)
    const messageForm = document.getElementById('messageForm');
    messageForm.addEventListener('submit', () => {
        setTimeout(() => scrollToBottom(), 100); // delay supaya chat baru sudah ditambahkan
    });
</script>
@endsection
