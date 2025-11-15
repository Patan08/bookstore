@extends('layouts.app')

@section('content')
<div class="p-6 pt-24">
    <div class="flex flex-col md:flex-row justify-between items-center mb-6">
        <h1 class="text-2xl font-bold">Manage Orders</h1>

        {{-- Filter Dropdown --}}
        <form method="GET" class="flex items-center space-x-3">
            <select name="filter" onchange="this.form.submit()" 
                class="border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-400">
                <option value="">All Orders</option>
                <option value="pending" {{ request('filter') == 'pending' ? 'selected' : '' }}>Pending</option>
                <option value="cancel_requested" {{ request('filter') == 'cancel_requested' ? 'selected' : '' }}>Cancel Requested</option>
                <option value="completed" {{ request('filter') == 'completed' ? 'selected' : '' }}>Completed</option>
                <option value="cancelled" {{ request('filter') == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
            </select>
        </form>
    </div>

    {{-- Action Buttons --}}
    @if($filter === 'pending' && $orders->count() > 0)
        <form action="{{ route('admin.orders.acceptAll') }}" method="POST" class="mb-4">
            @csrf
            @method('PATCH')
            <button type="submit" 
                class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg font-semibold transition">
                ✅ Accept All Pending Orders
            </button>
        </form>
    @elseif($filter === 'cancel_requested' && $orders->count() > 0)
        <form action="{{ route('admin.orders.cancelAll') }}" method="POST" class="mb-4">
            @csrf
            @method('PATCH')
            <button type="submit" 
                class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg font-semibold transition">
                ❌ Cancel All Requested Orders
            </button>
        </form>
    @endif

    {{-- Orders Table --}}
    <div class="bg-white shadow rounded-lg overflow-hidden">
        <table class="w-full text-left border-collapse">
            <thead class="bg-gray-100">
                <tr>
                    <th class="p-3">Order ID</th>
                    <th class="p-3">User</th>
                    <th class="p-3">Status</th>
                    <th class="p-3 text-center">Cancel Req.</th>
                    <th class="p-3 text-right">Total</th>
                    <th class="p-3 text-center">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($orders as $order)
                <tr class="border-b hover:bg-gray-50 {{ $order->cancel_requested ? 'bg-yellow-50' : '' }}">
                    <td class="p-3 font-medium">#{{ $order->id }}</td>
                    <td class="p-3">{{ $order->user->name }}</td>
                    <td class="p-3 capitalize">
                        <span class="{{ 
                            $order->status === 'completed' ? 'text-green-600' : 
                            ($order->status === 'cancelled' ? 'text-red-600' : 'text-blue-600') 
                        }}">
                            {{ ucfirst($order->status) }}
                        </span>
                    </td>
                    <td class="p-3 text-center">
                        @if($order->cancel_requested)
                            <span class="text-yellow-600 font-semibold">Yes</span>
                        @else
                            <span class="text-gray-400">No</span>
                        @endif
                    </td>
                    <td class="p-3 text-right font-semibold">${{ number_format($order->total_price, 2) }}</td>
                    <td class="p-3 text-center space-x-2">
                        <a href="{{ route('admin.orders.show', $order->id) }}" class="text-blue-600 hover:underline">View</a>

                        @if($order->cancel_requested)
                        <form action="{{ route('admin.orders.approveCancel', $order->id) }}" method="POST" class="inline">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="text-red-600 hover:underline font-semibold">Approve Cancel</button>
                        </form>
                        @elseif($order->status === 'pending')
                        <form action="{{ route('admin.orders.updateStatus', ['order'=>$order->id, 'status'=>'completed']) }}" method="POST" class="inline">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="text-green-600 hover:underline font-semibold">Mark Completed</button>
                        </form>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center py-6 text-gray-500">No orders found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6">
        {{ $orders->links() }}
    </div>
</div>
@endsection
