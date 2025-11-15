@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-50 py-10 px-4 md:px-8">
    <div class="max-w-4xl mx-auto bg-white rounded-2xl shadow p-6 md:p-10">
        <h1 class="text-2xl font-bold mb-6 text-gray-800">Order #{{ $order->id }}</h1>

        <div class="space-y-4">
            <p><span class="font-semibold text-gray-700">Status:</span> 
                <span class="{{ 
                    $order->status === 'completed' ? 'text-green-600' :
                    ($order->status === 'cancelled' ? 'text-red-600' :
                    ($order->cancel_requested ? 'text-yellow-500' : 'text-blue-600')) 
                }}">
                    {{ $order->cancel_requested ? 'Cancel Requested' : ucfirst($order->status) }}
                </span>
            </p>
            <p><span class="font-semibold text-gray-700">Total:</span> ${{ number_format($order->total_price, 2) }}</p>
            <p><span class="font-semibold text-gray-700">Payment Method:</span> {{ $order->payment_method ?? '-' }}</p>
            <p><span class="font-semibold text-gray-700">Address:</span> {{ $order->address }}</p>
            <p><span class="font-semibold text-gray-700">Placed At:</span> {{ $order->created_at->format('M d, Y H:i') }}</p>
        </div>

        <h2 class="text-xl font-semibold mt-8 mb-4">Items</h2>
        <div class="divide-y">
            @foreach($order->items as $item)
            <div class="flex items-center justify-between py-3">
                <div class="flex items-center space-x-3">
                    <img src="{{ asset('images/'.$item->book->cover_image) }}" alt="{{ $item->book->title }}" class="w-14 h-18 object-cover rounded">
                    <div>
                        <p class="font-medium">{{ $item->book->title }}</p>
                        <p class="text-sm text-gray-500">x{{ $item->quantity }}</p>
                    </div>
                </div>
                <p class="font-semibold text-blue-600">${{ number_format($item->price * $item->quantity, 2) }}</p>
            </div>
            @endforeach
        </div>

        {{-- Request Cancel --}}
        @if($order->status === 'pending' && !$order->cancel_requested)
            <form action="{{ route('user.orders.requestCancel', $order->id) }}" method="POST" class="mt-8">
                @csrf
                @method('PATCH')
                <button type="submit"
                    class="bg-red-500 text-white px-6 py-2 rounded-lg font-semibold hover:bg-red-600 transition">
                    Request Cancel
                </button>
            </form>
        @elseif($order->cancel_requested)
            <p class="mt-6 text-yellow-600 font-semibold">You have requested to cancel this order. Please wait for admin approval.</p>
        @endif

        <div class="mt-6">
            <a href="{{ route('user.orders.index') }}" class="text-blue-500 hover:underline text-sm">
                ← Back to Orders
            </a>
        </div>
    </div>
</div>
@endsection
