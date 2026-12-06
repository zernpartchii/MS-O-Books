<?php

use App\Http\Controllers\BookController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\DesignController;
use App\Http\Controllers\PublisherController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', [DesignController::class, 'index'])->name('interface/index');
Route::get('/interface/publisher', [DesignController::class, 'publisher'])->name('interface/publisher');
Route::get('/interface/books', [DesignController::class, 'allbooks'])->name('interface/books');
Route::get('/interface/about', [DesignController::class, 'about'])->name('interface/about');
Route::get('/interface/contact', [DesignController::class, 'contact'])->name('interface/contact');
Route::get('/interface/cart', [DesignController::class, 'cart'])->name('interface/cart');
Route::post('searchProduct', [DesignController::class, 'searchProduct'])->name('searchProduct');
Route::get('/interface/search', [DesignController::class, 'search'])->name('interface/search');
Route::get('/interface/brandNew', [DesignController::class, 'brandNewBooks'])->name('interface/brandNew');
Route::get('/interface/secondHand', [DesignController::class, 'secondHandBooks'])->name('interface/secondHand');

Route::get('/form/login', [UserController::class, 'login'])->name('form/login')->middleware('alreadyLoggedIn');
Route::get('/form/signup', [UserController::class, 'signup'])->name('form/signup')->middleware('alreadyLoggedIn');
Route::get('logout', [UserController::class, 'logout'])->name('logout');

Route::post('registervalidate', [UserController::class, 'registervalidate'])->name('registervalidate');
Route::post('loginvalidate', [UserController::class, 'loginvalidate'])->name('loginvalidate');

Route::get('/homepage/home', [BookController::class, 'latestBooks'])->name('homepage/home')->middleware('isLoggedIn');
Route::get('/homepage/publisher', [BookController::class, 'publishers'])->name('homepage/publisher')->middleware('isLoggedIn');
Route::get('/homepage/books', [BookController::class, 'index'])->name('homepage/books')->middleware('isLoggedIn');
Route::get('/homepage/brandNew', [BookController::class, 'brandNewBooks'])->name('homepage/brandNew')->middleware('isLoggedIn');
Route::get('/homepage/secondHand', [BookController::class, 'secondHandBooks'])->name('homepage/secondHand')->middleware('isLoggedIn');
Route::get('/homepage/bookPub/{publisher}', [BookController::class, 'bookPub'])->name('homepage/bookPub')->middleware('isLoggedIn');
Route::get('/homepage/bookDetails/{id}', [BookController::class, 'bookDetail'])->name('homepage/bookDetails')->middleware('isLoggedIn');
Route::get('/homepage/about', [BookController::class, 'about'])->name('homepage/about')->middleware('isLoggedIn');
Route::get('/homepage/orders', [BookController::class, 'orders'])->name('homepage/orders')->middleware('isLoggedIn');
Route::get('/homepage/myOrders', [BookController::class, 'myOrders'])->name('homepage/myOrders')->middleware('isLoggedIn');
Route::get('/homepage/contact', [BookController::class, 'contact'])->name('homepage/contact')->middleware('isLoggedIn');
Route::get('/homepage/addbook', [BookController::class, 'addbook'])->name('homepage/addbook')->middleware('isLoggedIn');
Route::get('/homepage/myBooks', [BookController::class, 'myBooks'])->name('homepage/myBooks')->middleware('isLoggedIn');
Route::get('/homepage/editbook/{id}', [BookController::class, 'editbook'])->name('editbook')->middleware('isLoggedIn');
Route::post('/homepage/updateBook', [BookController::class, 'updateBook'])->name('updateBook')->middleware('isLoggedIn');
Route::get('/homepage/cart/{id}', [CartController::class, 'index'])->name('homepage/cart')->middleware('isLoggedIn');
Route::get('/homepage/checkout/{id}', [CartController::class, 'checkout'])->name('homepage/checkout')->middleware('isLoggedIn');
Route::get('/homepage/order_status/{status}/{id}', [CartController::class, 'order_status'])->name('order_status')->middleware('isLoggedIn');

Route::post('search', [BookController::class, 'search'])->name('search');
Route::post('purchase', [CartController::class, 'purchase'])->name('purchase');

Route::resource('/books', BookController::class);
Route::resource('/cart', CartController::class);

Route::delete('/deleteBook/{id}', [BookController::class, 'deleteMybook'])->name('deleteMybook');
