<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\AdminOrderController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\StoreController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Storefront (open to everyone)
|--------------------------------------------------------------------------
*/
Route::get('/', [StoreController::class, 'home'])->name('home');
Route::get('/books', [StoreController::class, 'catalog'])->name('catalog');
Route::get('/books/{id}', [StoreController::class, 'show'])->whereNumber('id')->name('book.show');
Route::get('/publishers', [StoreController::class, 'publishers'])->name('publishers');
Route::get('/about', [StoreController::class, 'about'])->name('about');
Route::get('/contact', [StoreController::class, 'contact'])->name('contact');
Route::post('/contact', [StoreController::class, 'sendContact'])->middleware('throttle:5,1')->name('contact.send');
Route::post('/newsletter', [StoreController::class, 'subscribe'])->middleware('throttle:10,1')->name('newsletter.subscribe');

/*
|--------------------------------------------------------------------------
| Cart (guests and customers)
|--------------------------------------------------------------------------
*/
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::get('/cart/summary', [CartController::class, 'summary'])->name('cart.summary');
Route::post('/cart', [CartController::class, 'store'])->name('cart.store');
Route::patch('/cart/{bookId}', [CartController::class, 'update'])->whereNumber('bookId')->name('cart.update');
Route::delete('/cart/{bookId}', [CartController::class, 'destroy'])->whereNumber('bookId')->name('cart.destroy');

/*
|--------------------------------------------------------------------------
| Authentication
|--------------------------------------------------------------------------
*/
Route::middleware('alreadyLoggedIn')->group(function () {
    Route::get('/login', [UserController::class, 'login'])->name('login');
    Route::get('/register', [UserController::class, 'signup'])->name('register');
    Route::get('/forgot-password', [UserController::class, 'forgotPassword'])->name('password.request');
    Route::get('/reset-password/{token}', [UserController::class, 'resetPasswordForm'])->name('password.reset');
});
Route::post('/login', [UserController::class, 'loginvalidate'])->middleware('throttle:10,1')->name('loginvalidate');
Route::post('/register', [UserController::class, 'registervalidate'])->middleware('throttle:10,1')->name('registervalidate');
Route::post('/forgot-password', [UserController::class, 'sendResetLink'])->middleware('throttle:5,1')->name('password.email');
Route::post('/reset-password', [UserController::class, 'resetPassword'])->name('password.update');
Route::match(['get', 'post'], '/logout', [UserController::class, 'logout'])->name('logout');

/*
|--------------------------------------------------------------------------
| Signed-in customers
|--------------------------------------------------------------------------
*/
Route::middleware('isLoggedIn')->group(function () {
    // Checkout
    Route::get('/checkout', [CheckoutController::class, 'show'])->name('checkout');
    Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');
    Route::post('/purchase', [CheckoutController::class, 'store'])->name('purchase');
    Route::get('/checkout/confirmation/{id}', [CheckoutController::class, 'confirmation'])->whereNumber('id')->name('checkout.confirmation');

    // Account dashboard
    Route::get('/account', [AccountController::class, 'index'])->name('account.index');
    Route::get('/account/orders', [AccountController::class, 'orders'])->name('account.orders');
    Route::get('/account/orders/{id}', [AccountController::class, 'showOrder'])->whereNumber('id')->name('account.orders.show');
    Route::post('/account/orders/{id}/cancel', [AccountController::class, 'cancelOrder'])->whereNumber('id')->name('account.orders.cancel');
    Route::get('/account/profile', [AccountController::class, 'profile'])->name('account.profile');
    Route::put('/account/profile', [AccountController::class, 'updateProfile'])->name('account.profile.update');
    Route::put('/account/password', [AccountController::class, 'updatePassword'])->name('account.password.update');
    Route::get('/account/addresses', [AccountController::class, 'addresses'])->name('account.addresses');
    Route::post('/account/addresses', [AccountController::class, 'storeAddress'])->name('account.addresses.store');
    Route::put('/account/addresses/{id}', [AccountController::class, 'updateAddress'])->whereNumber('id')->name('account.addresses.update');
    Route::post('/account/addresses/{id}/default', [AccountController::class, 'defaultAddress'])->whereNumber('id')->name('account.addresses.default');
    Route::delete('/account/addresses/{id}', [AccountController::class, 'destroyAddress'])->whereNumber('id')->name('account.addresses.destroy');

    // Reviews
    Route::post('/books/{bookId}/reviews', [ReviewController::class, 'store'])->whereNumber('bookId')->name('reviews.store');
    Route::delete('/books/{bookId}/reviews', [ReviewController::class, 'destroy'])->whereNumber('bookId')->name('reviews.destroy');

    // Sell a book (original seller pages, same URLs)
    Route::get('/homepage/myBooks', [BookController::class, 'myBooks'])->name('homepage/myBooks');
    Route::get('/homepage/addbook', [BookController::class, 'addbook'])->name('homepage/addbook');
    Route::post('/books', [BookController::class, 'store'])->name('books.store');
    Route::get('/homepage/editbook/{id}', [BookController::class, 'editbook'])->whereNumber('id')->name('editbook');
    Route::post('/homepage/updateBook', [BookController::class, 'updateBook'])->name('updateBook');
    Route::delete('/deleteBook/{id}', [BookController::class, 'deleteMybook'])->whereNumber('id')->name('deleteMybook');

    // Administration (original order list URL)
    Route::middleware('isAdmin')->group(function () {
        Route::get('/homepage/orders', [AdminOrderController::class, 'index'])->name('homepage/orders');
        Route::get('/admin/orders/{id}', [AdminOrderController::class, 'show'])->whereNumber('id')->name('admin.orders.show');
        Route::post('/homepage/order_status/{status}/{id}', [AdminOrderController::class, 'updateStatus'])->whereNumber('id')->name('order_status');
    });
});

/*
|--------------------------------------------------------------------------
| Original URLs: kept working by redirecting to their new home
|--------------------------------------------------------------------------
*/
Route::permanentRedirect('/interface/index', '/');
Route::permanentRedirect('/interface/books', '/books');
Route::permanentRedirect('/interface/publisher', '/publishers');
Route::permanentRedirect('/interface/about', '/about');
Route::permanentRedirect('/interface/contact', '/contact');
Route::permanentRedirect('/interface/cart', '/cart');
Route::permanentRedirect('/interface/search', '/books');
Route::permanentRedirect('/interface/brandNew', '/books?condition=brand-new');
Route::permanentRedirect('/interface/secondHand', '/books?type=SH');
Route::permanentRedirect('/form/login', '/login');
Route::permanentRedirect('/form/signup', '/register');
Route::permanentRedirect('/homepage/home', '/');
Route::permanentRedirect('/homepage/books', '/books');
Route::permanentRedirect('/homepage/brandNew', '/books?condition=brand-new');
Route::permanentRedirect('/homepage/secondHand', '/books?type=SH');
Route::permanentRedirect('/homepage/publisher', '/publishers');
Route::permanentRedirect('/homepage/about', '/about');
Route::permanentRedirect('/homepage/contact', '/contact');
Route::permanentRedirect('/homepage/myOrders', '/account/orders');
Route::get('/homepage/bookPub/{publisher}', fn (string $publisher) => redirect()->route('catalog', ['publisher' => $publisher], 301));
Route::get('/homepage/bookDetails/{id}', fn (int $id) => redirect()->route('book.show', $id, 301))->whereNumber('id');
Route::get('/homepage/cart/{id?}', fn () => redirect()->route('cart.index', [], 301));
Route::get('/homepage/checkout/{id?}', fn () => redirect()->route('checkout', [], 301));
Route::post('searchProduct', [StoreController::class, 'legacySearch'])->name('searchProduct');
Route::post('search', [StoreController::class, 'legacySearch'])->name('search');
