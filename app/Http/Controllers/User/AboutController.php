<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Book;
use App\Models\User;
use App\Models\Order;

class AboutController extends Controller
{
    public function index()
    {
        $stats = [
            'books' => Book::count(),
            'users' => User::count(),
            'orders' => Order::count(),
        ];

        // contoh team members (bisa ambil dari user dengan role=admin)
        $team = User::where('role', 'admin')->get();

        return view('user.about', compact('stats', 'team'));
    }
}
