<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\{Cart, Order, OrderItem, Book};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CheckoutController extends Controller
{
    public function store(Request $request)
    {
        $user = Auth::user();
        $cartItems = Cart::where('user_id', $user->id)->with('book')->get();

        if ($cartItems->isEmpty()) {
            return back()->with('error', 'Your cart is empty.');
        }

        try {
            DB::transaction(function () use ($cartItems, $user, $request) {

                // Hitung total harga
                $total = $cartItems->sum(fn($item) => $item->book->price * $item->quantity);

                // Buat order baru
                $order = Order::create([
                    'user_id' => $user->id,
                    'total_price' => $total,
                    'status' => 'pending',
                    'payment_method' => $request->payment_method ?? 'COD',
                    'address' => $request->address ?? 'Unknown Address',
                ]);

                foreach ($cartItems as $item) {
                    $book = $item->book;

                    // Cek stok dulu
                    if ($book->stock < $item->quantity) {
                        throw new \Exception("Stock for {$book->title} is not enough.");
                    }

                    // Buat order item
                    OrderItem::create([
                        'order_id' => $order->id,
                        'book_id' => $book->id,
                        'quantity' => $item->quantity,
                        'price' => $book->price,
                    ]);

                    // Update stok & sold_count
                    $book->decrement('stock', $item->quantity);
                    $book->increment('sold_count', $item->quantity);
                }

                // Kosongkan keranjang
                Cart::where('user_id', $user->id)->delete();
            });

            return redirect()
                ->route('user.orders.index')
                ->with('success', 'Order placed successfully!');
        } catch (\Exception $e) {
            return back()->with('error', 'Checkout failed: ' . $e->getMessage());
        }
    }
}
