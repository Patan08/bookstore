<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    public function index()
    {
        $query = Order::where('user_id', Auth::id())->latest();

        if (request()->has('status') && request('status') !== '') {
            $query->where('status', request('status'));
        }

        $orders = $query->paginate(6);

        return view('user.orders.index', compact('orders'));
    }

    public function show(Order $order)
    {
        if ($order->user_id !== Auth::id()) abort(403);
        $order->load('items.book');
        return view('user.orders.show', compact('order'));
    }

    public function requestCancel(Order $order)
    {
        if ($order->user_id !== Auth::id()) abort(403);

        if ($order->status !== 'pending') {
            return back()->with('error', 'Only pending orders can be requested for cancellation.');
        }

        if ($order->cancel_requested) {
            return back()->with('error', 'You already requested to cancel this order.');
        }

        $order->update(['cancel_requested' => true]);

        return back()->with('success', 'Cancellation request sent successfully.');
    }
}
