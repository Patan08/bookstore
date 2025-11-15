@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-50 py-10 px-4 md:px-8">

    <div class="max-w-6xl mx-auto bg-white rounded-2xl shadow-lg p-6 md:p-10">
        <div class="flex flex-col md:flex-row justify-between items-center mb-6">
            <h1 class="text-2xl font-bold text-gray-800 mb-4 md:mb-0">My Orders</h1>

            {{-- Filter Status --}}
            <form method="GET" class="flex space-x-2">
                <select name="status" onchange="this.form.submit()" 
                        class="border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-400 focus:outline-none">
                    <option value="">All Orders</option>
                    <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="accepted" {{ request('status') === 'accepted' ? 'selected' : '' }}>Accepted</option>
                    <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>Completed</option>
                    <option value="cancelled" {{ request('status') === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                </select>
            </form>
        </div>

        @if($orders->isEmpty())
            <div class="text-center py-20 text-gray-500">
                <p>No orders found 📭</p>
                <a href="{{ route('user.books.index') }}" class="text-blue-600 hover:underline">Shop now</a>
            </div>
        @else
        <div class="space-y-6">
            @foreach($orders as $order)
            <div class="border rounded-xl p-5 hover:shadow-lg transition bg-gray-50">
                <div class="flex flex-col md:flex-row justify-between items-start md:items-center">
                    
                    {{-- LEFT: Order Info --}}
                    <div>
                        <p class="text-gray-800 font-semibold">Order #{{ $order->id }}</p>
                        <p class="text-sm text-gray-500">Placed on {{ $order->created_at->format('M d, Y - H:i') }}</p>
                        <p class="text-sm mt-1">
                            <span class="font-medium text-gray-700">Payment:</span>
                            {{ strtoupper($order->payment_method) ?? '-' }}
                        </p>
                        <p class="text-sm mt-1">
                            <span class="font-medium text-gray-700">Status:</span>
                            <span class="font-semibold
                                {{ $order->status === 'completed' ? 'text-green-600' :
                                   ($order->status === 'accepted' ? 'text-blue-600' :
                                   ($order->status === 'cancelled' ? 'text-red-600' : 'text-yellow-600')) }}">
                                {{ ucfirst($order->status) }}
                            </span>
                        </p>

                        {{-- Jika user sudah minta cancel --}}
                        @if($order->cancel_requested)
                            <p class="text-sm text-yellow-600 font-semibold mt-1">
                                Cancel Requested — Waiting for admin approval
                            </p>
                        @endif
                    </div>

                    {{-- RIGHT: Total & Action --}}
                    <div class="text-right mt-4 md:mt-0">
                        <p class="text-xl font-bold text-blue-600 mb-3">${{ number_format($order->total_price, 2) }}</p>
                        <div class="flex items-center justify-end space-x-2">
                            
                            {{-- View Details --}}
                            <a href="{{ route('user.orders.show', $order->id) }}" 
                               class="text-sm bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg shadow transition">
                                View Details
                            </a>

                            {{-- Request Cancel Button (hanya kalau pending & belum request cancel) --}}
                            @if($order->status === 'pending' && !$order->cancel_requested)
                                <form action="{{ route('user.orders.requestCancel', $order->id) }}" 
                                      method="POST" 
                                      onsubmit="return confirm('Are you sure you want to request cancellation for this order?')">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" 
                                            class="text-sm bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg shadow transition">
                                        Request Cancel
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        {{-- Pagination --}}
        <div class="mt-8">
            {{ $orders->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
