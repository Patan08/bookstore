<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\{
    DashboardController as AdminDashboard,
    CategoryController as AdminCategory,
    BookController as AdminBook,
    OrderController as AdminOrder,
    UserController as AdminUser,
    MessageController as AdminMessage
};
use App\Http\Controllers\User\{
    DashboardController as UserDashboard,
    OrderController as UserOrder,
    WishlistController as UserWishlist,
    ReviewController as UserReview,
    MessageController as UserMessage,
    BookController as UserBookController,
    CartController,
    CheckoutController
};

use App\Http\Controllers\User\AboutController;

require __DIR__.'/auth.php';


// ================= HOME =================
Route::get('/', [UserDashboard::class, 'home'])->name('home');


// ================= PROFILE =================
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});


// ================= ADMIN =================
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {

    // Dashboard
    Route::get('dashboard', [AdminDashboard::class, 'index'])->name('dashboard');

    // Categories & Books
   // Books
Route::resource('books', AdminBook::class)->except(['show']);
Route::get('books', [AdminBook::class, 'index'])->name('books.index');

// Categories
Route::resource('categories', AdminCategory::class)->except(['show']);


    // Orders
    Route::prefix('orders')->name('orders.')->group(function () {
        Route::get('/', [AdminOrder::class, 'index'])->name('index');
        Route::get('{order}', [AdminOrder::class, 'show'])->name('show');
        Route::patch('{order}/status/{status}', [AdminOrder::class, 'updateStatus'])->name('updateStatus');
        Route::patch('{order}/approve-cancel', [AdminOrder::class, 'approveCancel'])->name('approveCancel');
        Route::patch('accept-all', [AdminOrder::class, 'acceptAllPending'])->name('acceptAll');
        Route::patch('cancel-all', [AdminOrder::class, 'cancelAllRequested'])->name('cancelAll');
    });

    // Users
    Route::prefix('users')->name('users.')->group(function () {
        Route::get('/', [AdminUser::class, 'index'])->name('index'); // list user
        Route::get('{user}/edit', [AdminUser::class, 'edit'])->name('edit'); // edit user
    });

    // Messages / Chat
    Route::prefix('messages')->name('messages.')->group(function () {
        Route::get('/', [AdminMessage::class, 'index'])->name('index'); // daftar semua user chat
        Route::get('{user}', [AdminMessage::class, 'showUserThread'])->name('showUser'); // chat thread per user
        Route::post('reply/{message}', [AdminMessage::class, 'reply'])->name('reply'); // reply admin
    });
});


// ================= USER =================
Route::middleware(['auth', 'verified'])->prefix('user')->name('user.')->group(function () {

    // Dashboard & Books
    Route::get('dashboard', [UserDashboard::class, 'index'])->name('dashboard');
    Route::get('books', [UserBookController::class, 'index'])->name('books.index');
    Route::get('books/{book}', [UserBookController::class, 'show'])->name('books.show');

    // Orders
    Route::get('orders', [UserOrder::class, 'index'])->name('orders.index');
    Route::get('orders/{order}', [UserOrder::class, 'show'])->name('orders.show');
    Route::patch('orders/{order}/request-cancel', [UserOrder::class, 'requestCancel'])->name('orders.requestCancel');

    // // Wishlist
    // Route::get('wishlist', [UserWishlist::class, 'index'])->name('wishlist');
    // Route::post('wishlist/{book}', [UserWishlist::class, 'store'])->name('wishlist.store');
    // Route::delete('wishlist/{id}', [UserWishlist::class, 'destroy'])->name('wishlist.destroy');

    // Cart & Checkout
    Route::get('cart', [CartController::class, 'index'])->name('cart.index');
    Route::post('cart/add', [CartController::class, 'add'])->name('cart.add');
    Route::delete('cart/{id}', [CartController::class, 'remove'])->name('cart.remove');
    Route::post('checkout', [CheckoutController::class, 'store'])->name('checkout.store');

    // Review
    Route::post('review/{book}', [UserReview::class, 'store'])->name('review.store');

    // Messages / Chat
    Route::prefix('messages')->name('messages.')->group(function () {
        Route::get('/', [UserMessage::class, 'index'])->name('index'); // lihat chat
        Route::post('/', [UserMessage::class, 'store'])->name('store'); // user kirim pesan baru
        Route::post('reply/{message}', [UserMessage::class, 'reply'])->name('reply'); // user balas pesan
    });
});


Route::middleware(['auth', 'verified'])->prefix('user')->name('user.')->group(function () {
    Route::get('about', [AboutController::class, 'index'])->name('about');
});


use App\Http\Controllers\User\WishlistController;

Route::prefix('user')->name('user.')->middleware('auth')->group(function() {
    Route::post('/wishlist/{book}', [WishlistController::class, 'store'])->name('wishlist.store');
    Route::get('/wishlist', [WishlistController::class, 'index'])->name('wishlist.index');
    Route::delete('/wishlist/{id}', [WishlistController::class, 'destroy'])->name('wishlist.destroy');
});