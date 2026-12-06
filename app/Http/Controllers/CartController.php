<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;

class CartController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index($id)
    {
        Session::put('task_url', request()->fullUrl());
        $carts = DB::select("CALL `cart`($id)");
        $totalOrder = DB::select("CALL `totalOrder`($id)");
        return view('homepage/cart', ['carts' => $carts, 'totalOrders' => $totalOrder]);
    }

    public function checkout($id)
    {
        Session::put('task_url', request()->fullUrl());
        $carts = DB::select("CALL `cart`($id)");
        $totalOrder = DB::select("CALL `totalOrder`($id)");
        return view('homepage/checkout', ['carts' => $carts, 'totalOrders' => $totalOrder]);
    }

    public function purchase(Request $request)
    {
        Session::put('task_url', request()->fullUrl());
        $input = $request->all();
        Order::create($input);
        return redirect('/homepage/home')->with('success', 'Purchased Success!');
    }
    
    public function order_status($status, $id)
    {
        DB::select("UPDATE orders SET status='$status' WHERE id=$id");
        return redirect()->back()->with('success', 'Status Updated Successfully!');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $carts = new Cart;
        $id = $request->input('book_id');
        $users_id = $request->input('users_id');
        $carts->book_id = $id;
        $carts->users_id = $users_id;
        $carts->qty = $request->input('qty');
        $carts->save();

        $url = Session::get('task_url');

        $url1 = Str::contains($url, 'search');
        $url2 = Str::contains($url, 'bookDetails');

        if ($url1 || $url2) {
            return redirect('homepage/books')->with('success', 'Book Added to cart!');
        }

        if (session('task_url')) {
            return redirect(session('task_url'))->with('success', 'Book Added to cart!');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Cart $cart)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Cart $cart)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Cart $cart)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        DB::select("DELETE FROM cart WHERE cart_id = $id");

        if (session('task_url')) {
            return redirect(session('task_url'))->with('success', 'Order Deleted!');
        }
    }
}
