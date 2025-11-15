<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Category;
use Illuminate\Http\Request;

class BookController extends Controller
{
    /**
     * Menampilkan daftar buku dengan filter dan pagination
     */
public function index(Request $request)
{
    $query = Book::query();

    // Search
    if ($request->has('search') && $request->search != '') {
        $query->where('title', 'like', '%' . $request->search . '%')
              ->orWhere('author', 'like', '%' . $request->search . '%');
    }

    // Filter berdasarkan type
    if ($request->has('filter') && $request->filter != '') {
        switch ($request->filter) {
            case 'top-seller':
                $query->orderBy('sold_count', 'desc');
                break;
            case 'new-release':
                $query->orderBy('created_at', 'desc');
                break;
            case 'promo':
                $query->where('is_promo', true);
                break;
        }
    }

    // Filter berdasarkan kategori
    if ($request->has('category') && $request->category != '') {
        $query->where('category_id', $request->category);
    }

    $books = $query->paginate(12)->withQueryString();
    $categories = Category::all();

    // Daftar wishlist user (array book_id)
    $wishlistIds = auth()->check() ? auth()->user()->wishlists()->pluck('book_id')->toArray() : [];

    return view('books.index', compact('books', 'categories', 'wishlistIds'));
}



    /**
     * Menampilkan detail buku
     */
    public function show(Book $book)
{
    $relatedBooks = Book::where('category_id', $book->category_id)
                        ->where('id', '!=', $book->id)
                        ->take(5)
                        ->get();

    $wishlistIds = auth()->check() ? auth()->user()->wishlists()->pluck('book_id')->toArray() : [];

    return view('books.show', compact('book', 'relatedBooks', 'wishlistIds'));
}


}
