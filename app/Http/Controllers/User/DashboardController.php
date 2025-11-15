<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\{Book, Order};
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
     // Halaman utama untuk guest (belum login)
    public function home()
    {
        $latestBooks = Book::latest()->take(8)->get();
        $topSellerBooks = Book::orderBy('sold_count', 'desc')->take(8)->get();

        return view('user.dashboard', compact('latestBooks', 'topSellerBooks'));
    }

    // Halaman dashboard untuk user yang sudah login
    public function index()
    {
        $latestBooks = Book::latest()->take(8)->get();
        $topSellerBooks = Book::orderBy('sold_count', 'desc')->take(8)->get();

        return view('user.dashboard', compact('latestBooks', 'topSellerBooks'));
    }
}