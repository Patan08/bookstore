<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\{Cart, Book};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    public function index()
    {
        $cartItems = Cart::where('user_id', Auth::id())->with('book')->get();
        return view('user.cart.index', compact('cartItems'));
    }

    public function add(Request $request)
    {
        $book = Book::findOrFail($request->book_id);

        $cartItem = Cart::where('user_id', Auth::id())
                        ->where('book_id', $book->id)
                        ->first();

        if ($cartItem) {
            $cartItem->increment('quantity');
        } else {
            Cart::create([
                'user_id' => Auth::id(),
                'book_id' => $book->id,
                'quantity' => 1,
            ]);
        }

        return redirect()->route('user.cart.index')->with('success', 'Book added to cart!');
    }

    public function remove($id)
{
    $item = Cart::where('user_id', Auth::id())
                ->where('id', $id)
                ->firstOrFail();

    // Jika qty lebih dari 1 → kurangi 1
    if ($item->quantity > 1) {
        $item->decrement('quantity');
    } else {
        // Jika qty 1 → hapus item
        $item->delete();
    }

    return back()->with('success', 'Item updated successfully.');
}

}
