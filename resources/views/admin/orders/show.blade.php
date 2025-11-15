@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-50 py-10 px-4 md:px-8">
    <div class="max-w-4xl mx-auto bg-white rounded-2xl shadow p-6 md:p-10">

        <h1 class="text-2xl font-bold mb-6 text-gray-800">Order #{{ $order->id }}</h1>

        <div class="space-y-3 text-gray-700">
            <p><strong>User:</strong> {{ $order->user->name }} ({{ $order->user->email }})</p>
            <p><strong>Status:</strong> {{ ucfirst($order->status) }}</p>
            <p><strong>Cancel Request:</strong> {{ $order->cancel_requested ? 'Yes' : 'No' }}</p>
            <p><strong>Total:</strong> ${{ number_format($order->total_price, 2) }}</p>
            <p><strong>Payment:</strong> {{ $order->payment_method ?? '-' }}</p>
            <p><strong>Address:</strong> {{ $order->address }}</p>
            <p><strong>Date:</strong> {{ $order->created_at->format('M d, Y H:i') }}</p>
        </div>

        <h2 class="text-xl font-semibold mt-8 mb-4">Items</h2>
        <div class="divide-y">
            @foreach($order->items as $item)
            <div class="flex items-center justify-between py-3">
                <div class="flex items-center space-x-3">
                    <img src="{{ asset('storage/'.$item->book->cover_image) }}" 
                         alt="{{ $item->book->title }}" 
                         class="w-14 h-18 object-cover rounded">
                    <div>
                        <p class="font-medium">{{ $item->book->title }}</p>
                        <p class="text-sm text-gray-500">x{{ $item->quantity }}</p>
                    </div>
                </div>
                <p class="font-semibold text-blue-600">${{ number_format($item->price * $item->quantity, 2) }}</p>
            </div>
            @endforeach
        </div>

        {{-- Tombol aksi admin --}}
        <div class="mt-8 flex space-x-4">
            @if($order->cancel_requested && $order->status === 'pending')
                <form action="{{ route('admin.orders.updateStatus', ['order'=>$order->id, 'status'=>'cancelled']) }}" method="POST">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="bg-red-500 text-white px-4 py-2 rounded hover:bg-red-600">
                        Approve Cancel
                    </button>
                </form>
            @elseif($order->status === 'pending')
                <form action="{{ route('admin.orders.updateStatus', ['order'=>$order->id, 'status'=>'completed']) }}" method="POST">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="bg-green-500 text-white px-4 py-2 rounded hover:bg-green-600">
                        Mark as Completed
                    </button>
                </form>
            @endif

            <a href="{{ route('admin.orders.index') }}" class="text-blue-500 hover:underline self-center">← Back to Orders</a>
        </div>

    </div>
</div>
@endsection
