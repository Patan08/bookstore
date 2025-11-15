<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{Book, Order, User, Message};
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // Statistik utama
        $stats = [
            'books' => Book::count(),
            'users' => User::count(),
            'orders' => Order::count(),

            // Pending asli = status pending tapi tidak request cancel
            'pending_orders' => Order::where('status', 'pending')
                                     ->where('cancel_requested', 0)
                                     ->count(),
            // salah karena cancel request bukan status tapi dia 
            // data sendir yang sifatnya boolean
            // Cancel request menggunakan kolom cancel_requested
            'cancel_requests' => Order::where('cancel_requested', 1)->count(),

            'completed_orders' => Order::where('status', 'completed')->count(),
            'messages' => Message::count(),
        ];

        // Recent Orders
        $recentOrders = Order::with('user')
                             ->latest()
                             ->take(5)
                             ->get();

        // Recent Messages
        $recentMessages = Message::latest()->take(5)->get();

        // Chart Data
        $ordersChart = [
            'labels' => ['Pending', 'Cancel Requests', 'Completed'],
            'data' => [
                $stats['pending_orders'],
                $stats['cancel_requests'],
                $stats['completed_orders'],
            ]
        ];

        return view('admin.dashboard', compact('stats', 'recentOrders', 'recentMessages', 'ordersChart'));
    }
}
