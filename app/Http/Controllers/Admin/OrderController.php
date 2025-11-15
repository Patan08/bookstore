<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;

class OrderController extends Controller
{
    public function index()
{
    $query = Order::with('user')->latest();

    // Filter status & cancel request
    $filter = request('filter');
    if ($filter === 'pending') {
        $query->where('status', 'pending')->where('cancel_requested', false);
    } elseif ($filter === 'cancel_requested') {
        $query->where('cancel_requested', true);
    } elseif ($filter === 'completed') {
        $query->where('status', 'completed');
    } elseif ($filter === 'cancelled') {
        $query->where('status', 'cancelled');
    }

    $orders = $query->paginate(10);

    return view('admin.orders.index', compact('orders', 'filter'));
}

public function acceptAllPending()
{
    $orders = Order::where('status', 'pending')
        ->where('cancel_requested', false)
        ->get();

    foreach ($orders as $order) {
        $order->update(['status' => 'completed']);
    }

    return back()->with('success', count($orders) . ' pending orders marked as completed.');
}

public function cancelAllRequested()
{
    $orders = Order::where('cancel_requested', true)->get();

    foreach ($orders as $order) {
        $order->update([
            'status' => 'cancelled',
            'cancel_requested' => false
        ]);

        // Kembalikan stok
        foreach ($order->items as $item) {
            $book = $item->book;
            $book->increment('stock', $item->quantity);
            $book->decrement('sold_count', $item->quantity);
        }
    }

    return back()->with('success', count($orders) . ' cancel requests approved.');
}



    public function show(Order $order)
    {
        $order->load('items.book', 'user');
        return view('admin.orders.show', compact('order'));
    }

    public function updateStatus(Order $order, $status)
    {
        $order->update(['status' => $status]);
        return back()->with('success', 'Order status updated successfully.');
    }

    public function approveCancel(Order $order)
{
    if ($order->cancel_requested && $order->status === 'pending') {
        $order->update([
            'status' => 'cancelled',
            'cancel_requested' => false
        ]);

        // Kembalikan stok
        foreach ($order->items as $item) {
            $book = $item->book;
            $book->increment('stock', $item->quantity);
            $book->decrement('sold_count', $item->quantity);
        }

        return back()->with('success', 'Order cancellation approved.');
    }

    return back()->with('error', 'Invalid cancel request.');
}

}
