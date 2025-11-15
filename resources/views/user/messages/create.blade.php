@extends('layouts.app')

@section('content')
<div class="container mx-auto p-6">
    <h1 class="text-2xl font-bold mb-4">Kirim Pesan ke Admin</h1>

    @if(session('success'))
        <div class="bg-green-100 text-green-700 p-2 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    <form action="{{ route('user.contact.store') }}" method="POST" class="space-y-4">
        @csrf
        <div>
            <label class="block mb-1 font-semibold">Subjek</label>
            <input type="text" name="subject" class="w-full border p-2 rounded" required>
        </div>
        <div>
            <label class="block mb-1 font-semibold">Pesan</label>
            <textarea name="message" rows="5" class="w-full border p-2 rounded" required></textarea>
        </div>
        <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded">Kirim Pesan</button>
    </form>
</div>
@endsection
