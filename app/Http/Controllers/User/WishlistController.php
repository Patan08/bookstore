<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Wishlist;
use App\Models\Book;
use Illuminate\Support\Facades\Auth;

class WishlistController extends Controller
{
    // Menampilkan daftar wishlist user
    public function index()
{
    $wishlist = Auth::user()->wishlists()->with('book')->paginate(20); // batasi 20 per halaman
    return view('user.wishlist', compact('wishlist'));
}

    // Menambahkan buku ke wishlist
    public function store(Book $book)
    {
        Auth::user()->wishlists()->firstOrCreate([
            'book_id' => $book->id
        ]);

        return back()->with('success', 'Buku ditambahkan ke wishlist!');
    }

    // Menghapus buku dari wishlist
    public function destroy($id)
    {
        Wishlist::where('id', $id)
                ->where('user_id', Auth::id())
                ->delete();

        return back()->with('success', 'Buku dihapus dari wishlist.');
    }
}
