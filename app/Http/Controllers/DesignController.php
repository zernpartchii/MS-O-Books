<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;

class DesignController extends Controller
{
    public function index()
    {
        $latestBooks = DB::select("CALL `latestBooks`()");
        $bookSales = DB::select("CALL `bookSale`()");
        return view('interface/index', compact('latestBooks','bookSales'));
    }

    public function publisher()
    {
        $publisher = DB::select("CALL `publisher`()");
        return view('interface/publisher', ['publishers' => $publisher]);
    }

    public function allbooks()
    {
        $allBooks = DB::select("CALL `allBooks`()");
        return view('interface/books', compact('allBooks'));
    }

    public function brandNewBooks()
    {
        $brandNewBook = DB::select("CALL `brandNewBook`()");
        return view('interface/brandNew', ['brandNewBooks' => $brandNewBook]);
    }

    public function secondHandBooks()
    {
        $secondHandBook = DB::select("CALL `secondHandBook`()");
        return view('interface/secondHand', ['secondHandBooks' => $secondHandBook]);
    }

    public function about()
    {
        return view('interface/about');
    }

    public function contact()
    {
        return view('interface/contact');
    }

    public function cart()
    {
        return view('interface/cart');
    }

    public function searchProduct(Request $request)
    {

        $search = $request->input('search');
        $searchProduct = Str::replaceArray("'", [
            "\'", "\'", "\'", "\'", "\'",
            "\'", "\'", "\'", "\'", "\'",
            "\'", "\'", "\'", "\'", "\'",
            "\'", "\'", "\'", "\'", "\'",
        ], $search);

        if ($searchProduct != "") {

            $allBooks = DB::select("SELECT * FROM `books` 
            WHERE title LIKE '%$searchProduct%' OR publisher LIKE '%$searchProduct%'");

            if ($allBooks) {
                return view('interface/search', compact('allBooks'));
            } else {
                return redirect('interface/index')->with('fail', 'No products matched your search');
            }

            return back()->with('fail', 'No products matched your search');
        }
    }
}
