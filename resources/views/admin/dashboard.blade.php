@extends('layouts.app')

@section('content')
<div class="p-6 space-y-6">

    {{-- Header --}}
    <div class="mb-6">
        <h1 class="text-3xl font-bold text-gray-800">Admin Dashboard</h1>
        <p class="text-gray-500">Welcome back, {{ Auth::user()->name }} 👋</p>
    </div>

    {{-- Statistic Cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-4">
        
        {{-- Total Books --}}
        <div class="bg-white shadow rounded-lg p-4 flex items-center border-l-4 border-blue-500">
            <div class="flex-1">
                <p class="text-gray-500 text-sm">Total Books</p>
                <p class="text-2xl font-semibold text-gray-800">{{ $stats['books'] }}</p>
            </div>
            <div class="text-blue-500">
                <i class="fas fa-book fa-2x"></i>
            </div>
        </div>

        {{-- Total Users --}}
        <div class="bg-white shadow rounded-lg p-4 flex items-center border-l-4 border-green-500">
            <div class="flex-1">
                <p class="text-gray-500 text-sm">Users</p>
                <p class="text-2xl font-semibold text-gray-800">{{ $stats['users'] }}</p>
            </div>
            <div class="text-green-500">
                <i class="fas fa-users fa-2x"></i>
            </div>
        </div>

        {{-- Pending Orders --}}
        <div class="bg-white shadow rounded-lg p-4 flex items-center border-l-4 border-yellow-500">
            <div class="flex-1">
                <p class="text-gray-500 text-sm">Pending Orders</p>
                <p class="text-2xl font-semibold text-gray-800">{{ $stats['pending_orders'] }}</p>
            </div>
            <div class="text-yellow-500">
                <i class="fas fa-hourglass-half fa-2x"></i>
            </div>
        </div>

        {{-- Cancel Request --}}
        <div class="bg-white shadow rounded-lg p-4 flex items-center border-l-4 border-red-500">
            <div class="flex-1">
                <p class="text-gray-500 text-sm">Cancel Requests</p>
                <p class="text-2xl font-semibold text-gray-800">{{ $stats['cancel_requests'] }}</p>
            </div>
            <div class="text-red-500">
                <i class="fas fa-times-circle fa-2x"></i>
            </div>
        </div>

    </div>

    {{-- Charts --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

        {{-- Orders Chart --}}
        <div class="bg-white shadow rounded-lg p-5">
            <h2 class="text-xl font-semibold mb-4">Orders Status Chart</h2>
            <canvas id="ordersChart" height="200"></canvas>
        </div>

        {{-- Books vs Users Chart --}}
        <div class="bg-white shadow rounded-lg p-5">
            <h2 class="text-xl font-semibold mb-4">Books vs Users</h2>
            <canvas id="booksUsersChart" height="200"></canvas>
        </div>

    </div>

    {{-- Recent Orders --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-6">

        <div class="bg-white rounded-lg shadow p-5">
            <div class="flex justify-between items-center mb-4">
                <h2 class="text-xl font-semibold">Recent Orders</h2>
                <a href="{{ route('admin.orders.index') }}" class="text-blue-500 text-sm hover:underline">View all</a>
            </div>

            <table class="w-full text-sm text-left">
                <thead>
                    <tr class="border-b text-gray-600">
                        <th class="py-2 text-center">User</th>
                        <th class="py-2 text-center">Total</th>
                        <th class="py-2 text-center">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentOrders as $order)
                        <tr class="border-b hover:bg-gray-50">
                            <td class="py-2 text-center">{{ $order->user->name }}</td>
                            <td class="py-2 text-center">${{ number_format($order->total_price, 2) }}</td>

                            {{-- FIXED STATUS BADGE --}}
                            <td class="py-2 text-center">

                                @if($order->cancel_requested == 1)
                                    <span class="px-2 py-1 text-xs rounded bg-orange-100 text-orange-700">
                                        Cancel Requested
                                    </span>

                                @elseif($order->status == 'pending')
                                    <span class="px-2 py-1 text-xs rounded bg-yellow-100 text-yellow-700">
                                        Pending
                                    </span>

                                @elseif($order->status == 'completed')
                                    <span class="px-2 py-1 text-xs rounded bg-green-100 text-green-700">
                                        Completed
                                    </span>

                                @elseif($order->status == 'cancelled')
                                    <span class="px-2 py-1 text-xs rounded bg-red-100 text-red-700">
                                        Cancelled
                                    </span>

                                @else
                                    <span class="px-2 py-1 text-xs rounded bg-gray-200 text-gray-700">
                                        {{ ucfirst($order->status) }}
                                    </span>
                                @endif

                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="3" class="text-gray-500 py-3 text-center">No recent orders</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Recent Messages --}}
        <div class="bg-white rounded-lg shadow p-5">
            <div class="flex justify-between items-center mb-4">
                <h2 class="text-xl font-semibold">Recent Messages</h2>
                
            </div>

            <ul class="divide-y divide-gray-200">
                @forelse($recentMessages as $msg)
                    <li class="py-3">
                        <p class="font-medium text-gray-700">{{ $msg->user->name }} 
                            <span class="text-sm text-gray-400">({{ $msg->user->email }})</span>
                        </p>
                        <p class="text-sm text-gray-500 truncate">{{ $msg->message }}</p>
                    </li>
                @empty
                    <li class="py-4 text-center text-gray-500">No messages</li>
                @endforelse
            </ul>
        </div>

    </div>
</div>

{{-- Chart.js --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    // Orders Doughnut Chart
    new Chart(document.getElementById('ordersChart'), {
        type: 'doughnut',
        data: {
            labels: @json($ordersChart['labels']),
            datasets: [{
                data: @json($ordersChart['data']),
                backgroundColor: ['#FBBF24', '#FB423c', '#34D399'],
            }]
        },
        options: {
            responsive: true,
            plugins: { legend: { position: 'bottom' } }
        }
    });

    // Books vs Users Bar Chart
    new Chart(document.getElementById('booksUsersChart'), {
        type: 'bar',
        data: {
            labels: ['Books', 'Users'],
            datasets: [{
                label: 'Count',
                data: [{{ $stats['books'] }}, {{ $stats['users'] }}],
                backgroundColor: ['#3B82F6', '#10B981']
            }]
        },
        options: {
            responsive: true,
            plugins: { legend: { display: false } },
            scales: { y: { beginAtZero: true, precision: 0 } }
        }
    });
</script>

@endsection
